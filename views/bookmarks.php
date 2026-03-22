<?php
// views/bookmarks.php
$pdo = getDbConnection();

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT n.*, c.name as category_name
    FROM news n
    JOIN categories c ON n.category_id = c.id
    JOIN bookmarks b ON n.id = b.news_id
    WHERE b.user_id = ?
    ORDER BY n.created_at DESC
");
$stmt->execute([$userId]);
$bookmarkedNews = $stmt->fetchAll();
?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="var(--primary-color)" stroke="var(--primary-color)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
            <h1 style="margin: 0;">Your Bookmarks</h1>
        </div>
        <span class="badge" style="font-size: 1rem; padding: 0.5rem 1rem;"><?= count($bookmarkedNews) ?> saved</span>
    </div>

    <?php if (empty($bookmarkedNews)): ?>
        <div class="card" style="text-align: center; padding: 4rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#30363d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 1rem;"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
            <h2 style="margin: 0 0 0.5rem 0;">No bookmarks yet</h2>
            <p style="color: #8b949e; font-size: 1.1rem; margin-bottom: 1.5rem;">Save articles you want to read later.</p>
            <a href="/feed" class="btn btn-primary">Browse News</a>
        </div>
    <?php else: ?>
        <div class="news-grid">
            <?php foreach ($bookmarkedNews as $news): ?>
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
