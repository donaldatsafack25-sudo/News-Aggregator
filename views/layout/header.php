<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News Aggregator</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<?php if (isLoggedIn()): ?>
<nav class="navbar">
    <div class="navbar-brand">
        <svg xmlns="http://www.w3.org/-2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--primary-color)"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/></svg>
        NewsAggregator
    </div>
    <div class="navbar-links">
        <a href="/feed" class="<?= $path == '/feed' ? 'active' : '' ?>">Feed</a>
        <a href="/categories" class="<?= $path == '/categories' ? 'active' : '' ?>">Categories</a>
        <a href="/bookmarks" class="<?= $path == '/bookmarks' ? 'active' : '' ?>">Bookmarks</a>
        <a href="/profile" class="<?= $path == '/profile' ? 'active' : '' ?>">Profile</a>
        <a href="/logout" style="color: var(--danger-color);">Logout</a>
    </div>
</nav>
<?php endif; ?>

<main>
