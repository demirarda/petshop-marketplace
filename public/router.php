<?php
// PHP Built-in Server Router
// This file is used by PHP's built-in server to route all requests through index.php

// If the requested file exists, serve it directly
if (php_sapi_name() === 'cli-server') {
    $requestUri = $_SERVER['REQUEST_URI'];
    $file = __DIR__ . $requestUri;
    
    // If it's a file (not a directory) and it exists, serve it
    if ($requestUri !== '/' && file_exists($file) && is_file($file)) {
        return false; // Serve the file directly
    }
}

// Otherwise, route through index.php
require __DIR__ . '/index.php';
