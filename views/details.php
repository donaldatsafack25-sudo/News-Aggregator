<?php
// views/details.php
$pdo = getDbConnection();

$newsId = $_GET['id'] ?? null;
if (!$newsId) {
    echo "<div class='container'><h1>News not found</h1></div>";
    return;
}

$stmt = $pdo->prepare("
    SELECT n.*, c.name as category_name
    FROM news n
    JOIN categories c ON n.category_id = c.id
    WHERE n.id = ?
");
$stmt->execute([$newsId]);
$news = $stmt->fetch();

if (!$news) {
    echo "<div class='container'><h1>News not found</h1></div>";
    return;
}

// Handle bookmark toggle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_bookmark'])) {
    $userId = $_SESSION['user_id'];
    
    // Check if currently bookmarked
    $stmt = $pdo->prepare("SELECT * FROM bookmarks WHERE user_id = ? AND news_id = ?");
    $stmt->execute([$userId, $newsId]);
    $isBookmarked = $stmt->fetch();
    
    if ($isBookmarked) {
        $stmt = $pdo->prepare("DELETE FROM bookmarks WHERE user_id = ? AND news_id = ?");
        $stmt->execute([$userId, $newsId]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO bookmarks (user_id, news_id) VALUES (?, ?)");
        $stmt->execute([$userId, $newsId]);
    }
    
    // Redirect to prevent form resubmission
    header("Location: /details?id=" . $newsId);
    exit;
}

// Check bookmark state for rendering
$stmt = $pdo->prepare("SELECT * FROM bookmarks WHERE user_id = ? AND news_id = ?");
$stmt->execute([$_SESSION['user_id'], $newsId]);
$isBookmarked = (bool) $stmt->fetch();
?>

<div class="container">
    <a href="/feed" style="display: inline-block; margin-bottom: 2rem;">&larr; Back to Feed</a>
    
    <div class="card" style="padding: 3rem;">
        <div class="article-header">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <span class="badge" style="margin-bottom: 1rem; display: inline-block;">
                        <?= htmlspecialchars($news['category_name']) ?>
                    </span>
                    <h1 class="article-title"><?= htmlspecialchars($news['title']) ?></h1>
                    <p style="color: #8b949e; font-size: 0.9rem;">Published on <?= date('F j, Y', strtotime($news['created_at'])) ?></p>
                </div>
                
                <form method="POST">
                    <input type="hidden" name="toggle_bookmark" value="1">
                    <button type="submit" class="btn <?= $isBookmarked ? 'btn-outline' : 'btn-primary' ?> bookmark-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="<?= $isBookmarked ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="<?= $isBookmarked ? 'bookmarked' : '' ?>"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
                        <?= $isBookmarked ? 'Bookmarked' : 'Save' ?>
                    </button>
                </form>
            </div>
        </div>
        
        <?php if ($news['image_url']): ?>
            <img src="<?= htmlspecialchars($news['image_url']) ?>" alt="Article Image" class="article-img">
        <?php endif; ?>
        
        <div class="article-body">
            <?= nl2br(htmlspecialchars($news['content'])) ?>
        </div>
    </div>
</div>
