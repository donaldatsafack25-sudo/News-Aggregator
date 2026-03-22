<?php
// views/feed.php
$pdo = getDbConnection();

$categoryFilter = $_GET['category'] ?? null;

$query = "
    SELECT n.*, c.name as category_name
    FROM news n
    JOIN categories c ON n.category_id = c.id
";
$params = [];

if ($categoryFilter) {
    $query .= " WHERE c.name = ?";
    $params[] = $categoryFilter;
}

$query .= " ORDER BY n.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$newsItems = $stmt->fetchAll();
?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="margin: 0;"><?= $categoryFilter ? htmlspecialchars($categoryFilter) . ' News' : 'Latest News' ?></h1>
        <?php if ($categoryFilter): ?>
            <a href="/feed" class="btn btn-outline" style="padding: 0.5rem 1rem;">Clear Filter</a>
        <?php endif; ?>
    </div>

    <?php if (empty($newsItems)): ?>
        <div class="card" style="text-align: center; padding: 3rem;">
            <p style="color: #8b949e; font-size: 1.1rem;">No news articles found.</p>
        </div>
    <?php else: ?>
        <div class="news-grid">
            <?php foreach ($newsItems as $news): ?>
                <div class="card news-card">
                    <?php if ($news['image_url']): ?>
                        <img src="<?= htmlspecialchars($news['image_url']) ?>" alt="Cover" class="news-img">
                    <?php endif; ?>
                    <div class="news-content">
                        <span class="badge" style="margin-bottom: 0.75rem; display: inline-block; width: fit-content;">
                            <?= htmlspecialchars($news['category_name']) ?>
                        </span>
                        <h3 class="news-title">
                            <a href="/details?id=<?= $news['id'] ?>" style="color: inherit;"><?= htmlspecialchars($news['title']) ?></a>
                        </h3>
                        <p class="news-excerpt">
                            <?= htmlspecialchars(substr($news['content'], 0, 100)) ?>...
                        </p>
                        <div class="news-meta">
                            <span><?= date('M j, Y', strtotime($news['created_at'])) ?></span>
                            <a href="/details?id=<?= $news['id'] ?>" style="font-weight: 500;">Read more &rarr;</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
