<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MenuImageController extends Controller
{
    public function show(Item $item): BinaryFileResponse
    {
        $path = $item->image_path;

        abort_unless($path && str_starts_with($path, 'menu-images/'), 404);

        return $this->fileResponse($path);
    }

    public function showCategory(Category $category): BinaryFileResponse
    {
        $path = $category->image_path;

        abort_unless($path && str_starts_with($path, 'category-images/'), 404);

        return $this->fileResponse($path);
    }

    private function fileResponse(string $path): BinaryFileResponse
    {
        abort_unless(Storage::disk('local')->exists($path), 404);

        return response()->file(Storage::disk('local')->path($path), [
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
