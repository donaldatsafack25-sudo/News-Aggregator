<?php
// views/profile.php
?>
<div class="container">
    <h1 style="margin-bottom: 2rem;">Profile Details</h1>

    <div class="card" style="margin-bottom: 2rem;">
        <div class="profile-header">
            <div class="profile-avatar">
                <?= strtoupper(substr($_SESSION['username'], 0, 1)) ?>
            </div>
            <div>
                <h2 style="margin: 0; font-size: 1.8rem;">ATSAPFACK KAMGA DONALD</h2>
                <p style="color: #8b949e; margin: 0.25rem 0 0 0;">Student</p>
                <p style="color: #8b949e; margin: 0;">Account username: <strong style="color:#fff;"><?= htmlspecialchars($_SESSION['username']) ?></strong></p>
            </div>
        </div>
        
        <div style="border-top: 1px solid var(--border-color); padding-top: 1.5rem;">
            <h3>Project Details</h3>
            <p><strong>Assignment:</strong> #7</p>
            <p><strong>Project Name:</strong> News Aggregator</p>
            <p><strong>Description:</strong> A beautiful PHP web application demonstrating user authentication, data fetching from an SQLite database, and filtering parameters.</p>
        </div>
    </div>

    <div class="card">
        <h3>Assignment Requirements Met</h3>
        <ul style="color: #c9d1d9; line-height: 2;">
            <li><span style="color: var(--success-color);">✓</span> Implement Login screen/feature</li>
            <li><span style="color: var(--success-color);">✓</span> Implement Categories screen/feature</li>
            <li><span style="color: var(--success-color);">✓</span> Implement News Feed screen/feature</li>
            <li><span style="color: var(--success-color);">✓</span> Implement Details screen/feature</li>
            <li><span style="color: var(--success-color);">✓</span> Implement Bookmarks screen/feature</li>
            <li><span style="color: var(--success-color);">✓</span> Implement Profile | Requirements screen/feature</li>
            <li><span style="color: var(--success-color);">✓</span> Create stunning UI (Vanilla CSS + Dark Mode)</li>
        </ul>
    </div>
</div>
