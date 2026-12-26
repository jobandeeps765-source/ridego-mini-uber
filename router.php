<?php
/**
 * Router for PHP built-in development server
 * Maps requests to the correct folder based on the restructured layout:
 *   /            -> frontend/index.php
 *   /login.php   -> backend/login.php
 *   /css/*       -> frontend/css/*
 *   /js/*        -> frontend/js/*
 *   /images/*    -> frontend/images/*
 *   Other *.php  -> backend/*.php
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove trailing slash (except for root)
if ($uri !== '/' && substr($uri, -1) === '/') {
    $uri = rtrim($uri, '/');
}

// Root -> frontend/index.php
if ($uri === '/' || $uri === '/index.php') {
    require __DIR__ . '/frontend/index.php';
    return false;
}

// Static assets -> frontend/ (serve directly since they're outside docroot)
if (preg_match('#^/(css|js|images)/(.+)$#', $uri, $m)) {
    $file = __DIR__ . '/frontend/' . $m[1] . '/' . $m[2];
    if (file_exists($file)) {
        $ext = pathinfo($file, PATHINFO_EXTENSION);
        $mimes = [
            'css' => 'text/css',
            'js'  => 'application/javascript',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg'=> 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'ico' => 'image/x-icon',
            'woff'=> 'font/woff',
            'woff2'=>'font/woff2',
        ];
        if (isset($mimes[$ext])) {
            header('Content-Type: ' . $mimes[$ext]);
        }
        readfile($file);
        return true;
    }
}

// PHP files -> backend/
if (preg_match('#^/(.+\.php)$#', $uri, $m)) {
    $file = __DIR__ . '/backend/' . $m[1];
    if (file_exists($file)) {
        require $file;
        return true;
    }
}

// Fallback: check frontend then backend
$frontFile = __DIR__ . '/frontend' . $uri;
$backFile = __DIR__ . '/backend' . $uri;

if (file_exists($frontFile) && !is_dir($frontFile)) {
    $ext = pathinfo($frontFile, PATHINFO_EXTENSION);
    $mimes = ['css' => 'text/css', 'js' => 'application/javascript', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'svg' => 'image/svg+xml'];
    if (isset($mimes[$ext])) {
        header('Content-Type: ' . $mimes[$ext]);
        readfile($frontFile);
        return true;
    }
    require $frontFile;
    return true;
}
if (file_exists($backFile) && !is_dir($backFile)) {
    require $backFile;
    return true;
}

// 404
http_response_code(404);
echo '404 Not Found: ' . htmlspecialchars($uri);
