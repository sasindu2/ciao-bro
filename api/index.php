<?php

// Vercel invokes PHP applications from the api directory. Laravel's public
// front controller remains the single entry point for every web route.
require __DIR__.'/../public/index.php';
