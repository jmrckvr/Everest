<?php
// router.php - Routes requests for PHP development server

$request_uri = $_SERVER['REQUEST_URI'];
$requested_path = parse_url($request_uri, PHP_URL_PATH);
$requested_path = trim($requested_path, '/');

// Don't route to router.php itself
if (basename($requested_path) === 'router.php' || $requested_path === 'router.php') {
    return false;
}

// If it's a real file or directory that exists, let the dev server handle it
if ($requested_path && file_exists($requested_path)) {
    return false;
}

// Default to index.php in root if requesting root
if (empty($requested_path) || $requested_path === '') {
    $_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/index.php';
    chdir(__DIR__);
    include __DIR__ . '/index.php';
    exit;
}

// For API requests in app/api
if (strpos($requested_path, 'api/') === 0) {
    $api_file = __DIR__ . '/app/' . $requested_path . '.php';

    // Try with .php extension
    if (!file_exists($api_file)) {
        $api_file = __DIR__ . '/app/' . $requested_path;
    }

    // If still not found, try without .php
    if (!file_exists($api_file) && substr($requested_path, -4) === '.php') {
        $api_file = __DIR__ . '/app/' . substr($requested_path, 0, -4) . '.php';
    }

    if (file_exists($api_file)) {
        chdir(dirname($api_file));
        $_SERVER['SCRIPT_FILENAME'] = $api_file;
        include $api_file;
        exit;
    }
}

// For pages in app/pages
$page_file = __DIR__ . '/app/pages/' . $requested_path;

// Try with .php extension if not provided
if (!file_exists($page_file) && substr($page_file, -4) !== '.php') {
    $page_file = $page_file . '.php';
}

if (file_exists($page_file)) {
    // Set working directory and run the file
    chdir(dirname($page_file));
    $_SERVER['SCRIPT_FILENAME'] = $page_file;
    include $page_file;
    exit;
}

// Fallback: if a top-level pages file wasn't found, try the admin subdirectory
$admin_page_file = __DIR__ . '/app/pages/admin/' . $requested_path;
if (!file_exists($admin_page_file) && substr($admin_page_file, -4) !== '.php') {
    $admin_page_file .= '.php';
}
if (file_exists($admin_page_file)) {
    chdir(dirname($admin_page_file));
    $_SERVER['SCRIPT_FILENAME'] = $admin_page_file;
    include $admin_page_file;
    exit;
}

// File not found - return false to let dev server show 404
return false;
