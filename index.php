<?php
session_start();
require_once __DIR__ . '/config.php';

// Helper to check standard login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Simple router
$request_uri = $_SERVER['REQUEST_URI'];
$base_path = '/'; // Adjust if not running from root

// Strip query string for routing
$path = parse_url($request_uri, PHP_URL_PATH);

// Remove base path from the beginning if it exists to get the relative route
if ($base_path !== '/' && strpos($path, $base_path) === 0) {
    $path = substr($path, strlen($base_path));
}
if ($path === '' || $path === '/') { $path = '/feed'; }

$routes = [
    '/login' => 'views/login.php',
    '/logout' => 'views/logout.php',
    '/feed' => 'views/feed.php',
    '/categories' => 'views/categories.php',
    '/details' => 'views/details.php',
    '/bookmarks' => 'views/bookmarks.php',
    '/profile' => 'views/profile.php',
];

// Auth check for protected routes
$protected_routes = ['/feed', '/categories', '/details', '/bookmarks', '/profile'];

if (in_array($path, $protected_routes) && !isLoggedIn()) {
    header("Location: /login");
    exit;
}

// Require header
require_once __DIR__ . '/views/layout/header.php';

// Route matching
if (array_key_exists($path, $routes)) {
    require_once __DIR__ . '/' . $routes[$path];
} else {
    echo "<div class='container' style='text-align:center; padding: 5rem;'><h1>404 Not Found</h1><a href='/feed' class='btn btn-primary'>Go Home</a></div>";
}

// Require footer
require_once __DIR__ . '/views/layout/footer.php';
