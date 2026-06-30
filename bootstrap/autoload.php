<?php

declare(strict_types=1);

$basePath = dirname(__DIR__);
$installedJsonFile = $basePath . '/vendor/composer/installed.json';
$installedJson = is_file($installedJsonFile) ? json_decode((string) file_get_contents($installedJsonFile), true) : [];
$packages = $installedJson['packages'] ?? [];

$rootComposerFile = $basePath . '/composer.json';
$rootComposer = is_file($rootComposerFile) ? json_decode((string) file_get_contents($rootComposerFile), true) : [];

$psr4 = [];
$psr0 = [];
$classMap = [];
$files = [];

$addMap = static function (array &$target, string $prefix, array|string $paths) use ($basePath): void {
    foreach ((array) $paths as $path) {
        $normalized = str_starts_with($path, $basePath) ? $path : $basePath . '/' . ltrim($path, '/\\');
        $target[$prefix][] = $normalized;
    }
};

$tokenTypes = [
    T_CLASS,
    T_INTERFACE,
    T_TRAIT,
];

if (defined('T_ENUM')) {
    $tokenTypes[] = T_ENUM;
}

$scanClassmapFile = static function (string $file) use (&$classMap, $tokenTypes): void {
    if (!is_file($file) || !str_ends_with($file, '.php')) {
        return;
    }

    $code = (string) file_get_contents($file);
    $tokens = token_get_all($code);
    $count = count($tokens);
    $namespace = '';
    $collectNamespace = false;

    for ($i = 0; $i < $count; $i++) {
        $token = $tokens[$i];

        if (is_array($token)) {
            if ($token[0] === T_NAMESPACE) {
                $namespace = '';
                $collectNamespace = true;
                continue;
            }

            if ($collectNamespace) {
                if (in_array($token[0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)) {
                    continue;
                }

                $namespace .= $token[1];
                continue;
            }

            if (in_array($token[0], $tokenTypes, true)) {
                $previous = null;
                for ($j = $i - 1; $j >= 0; $j--) {
                    if (is_array($tokens[$j]) && in_array($tokens[$j][0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)) {
                        continue;
                    }
                    $previous = $tokens[$j];
                    break;
                }

                if (is_array($previous) && in_array($previous[0], [T_NEW, T_DOUBLE_COLON], true)) {
                    continue;
                }

                $next = null;
                for ($j = $i + 1; $j < $count; $j++) {
                    if (is_array($tokens[$j]) && in_array($tokens[$j][0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)) {
                        continue;
                    }
                    $next = $tokens[$j];
                    break;
                }

                if (!is_array($next) || $next[0] !== T_STRING) {
                    continue;
                }

                $full = ltrim(trim($namespace, "\\") . '\\' . $next[1], '\\');
                $classMap[$full] = $file;
            }
        } elseif ($collectNamespace && ($token === ';' || $token === '{')) {
            $collectNamespace = false;
        }
    }
};

$scanClassmapPath = static function (string $path) use (&$scanClassmapPath, $scanClassmapFile): void {
    if (!is_dir($path)) {
        $scanClassmapFile($path);
        return;
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS)
    );

    foreach ($iterator as $entry) {
        /** @var SplFileInfo $entry */
        if ($entry->isFile()) {
            $scanClassmapFile($entry->getPathname());
        }
    }
};

$processComposer = static function (array $autoload, string $packagePath) use (&$psr4, &$psr0, &$files, &$scanClassmapPath, $addMap): void {

    if (isset($autoload['psr-4'])) {
        foreach ($autoload['psr-4'] as $prefix => $paths) {
            $addMap($psr4, (string) $prefix, array_map(static fn ($path) => $packagePath . '/' . ltrim((string) $path, '/\\'), (array) $paths));
        }
    }

    if (isset($autoload['psr-0'])) {
        foreach ($autoload['psr-0'] as $prefix => $paths) {
            $addMap($psr0, (string) $prefix, array_map(static fn ($path) => $packagePath . '/' . ltrim((string) $path, '/\\'), (array) $paths));
        }
    }

    if (isset($autoload['files'])) {
        foreach ((array) $autoload['files'] as $file) {
            $files[] = $packagePath . '/' . ltrim((string) $file, '/\\');
        }
    }

    if (isset($autoload['classmap'])) {
        foreach ((array) $autoload['classmap'] as $path) {
            $scanClassmapPath($packagePath . '/' . ltrim((string) $path, '/\\'));
        }
    }
};

if (!empty($rootComposer['autoload'])) {
    $processComposer($rootComposer['autoload'], $basePath);
}

foreach ($packages as $package) {
    if (!is_array($package) || empty($package['install-path'])) {
        continue;
    }

    $packagePath = realpath($basePath . '/vendor/composer/' . ltrim((string) $package['install-path'], '/\\'))
        ?: ($basePath . '/vendor/composer/' . ltrim((string) $package['install-path'], '/\\'));
    $processComposer($package['autoload'] ?? [], $packagePath);
}

ksort($classMap);
foreach ($psr4 as &$paths) {
    $paths = array_values(array_unique($paths));
}
unset($paths);
foreach ($psr0 as &$paths) {
    $paths = array_values(array_unique($paths));
}
unset($paths);

spl_autoload_register(static function (string $class) use ($classMap, $psr4, $psr0): void {
    if (isset($classMap[$class])) {
        require_once $classMap[$class];
        return;
    }

    foreach ($psr4 as $prefix => $paths) {
        if (!str_starts_with($class, $prefix)) {
            continue;
        }

        $relative = str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
        foreach ($paths as $path) {
            $file = rtrim($path, '/\\') . '/' . $relative;
            if (is_file($file)) {
                require_once $file;
                return;
            }
        }
    }

    foreach ($psr0 as $prefix => $paths) {
        if ($prefix !== '' && !str_starts_with($class, $prefix)) {
            continue;
        }

        $relative = str_replace(['\\', '_'], DIRECTORY_SEPARATOR, substr($class, strlen($prefix))) . '.php';
        foreach ($paths as $path) {
            $file = rtrim($path, '/\\') . '/' . $relative;
            if (is_file($file)) {
                require_once $file;
                return;
            }
        }
    }
});

foreach (array_unique($files) as $file) {
    if (is_file($file)) {
        require_once $file;
    }
}

if (is_file($basePath . '/vendor/composer/InstalledVersions.php')) {
    require_once $basePath . '/vendor/composer/InstalledVersions.php';
}

return true;
