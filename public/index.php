<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));
define('BLISSBOX_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

// Custom BlissBox initialization
if (file_exists($blissboxInit = __DIR__.'/../bootstrap/blissbox.php')) {
    require $blissboxInit;
    blissbox_init();
}


// Preload common classes for better performance (PHP 7.4+)
if (function_exists('opcache_preload') && file_exists($preload = __DIR__.'/../bootstrap/preload.php')) {
    require $preload;
}

$app->handleRequest(Request::capture());