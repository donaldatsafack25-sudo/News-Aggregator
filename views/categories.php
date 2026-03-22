<?php
// views/categories.php
$pdo = getDbConnection();

$stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll();
?>

<div class="container">
    <h1 style="margin-bottom: 2rem;">Categories</h1>

    <div class="category-grid">
        <?php foreach ($categories as $category): ?>
            <a href="/feed?category=<?= urlencode($category['name']) ?>" class="card category-card" style="text-decoration: none;">
                <?= htmlspecialchars($category['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>
