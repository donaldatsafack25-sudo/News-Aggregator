<?php
require_once __DIR__ . '/config.php';

$pdo = getDbConnection();

try {
    // Drop existing tables for a clean seed
    $pdo->exec("DROP TABLE IF EXISTS bookmarks");
    $pdo->exec("DROP TABLE IF EXISTS news");
    $pdo->exec("DROP TABLE IF EXISTS categories");
    $pdo->exec("DROP TABLE IF EXISTS users");

    // Create 'users' table
    $pdo->exec("
        CREATE TABLE users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            password TEXT NOT NULL
        )
    ");

    // Create 'categories' table
    $pdo->exec("
        CREATE TABLE categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT UNIQUE NOT NULL
        )
    ");

    // Create 'news' table
    $pdo->exec("
        CREATE TABLE news (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            content TEXT NOT NULL,
            image_url TEXT,
            category_id INTEGER,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES categories(id)
        )
    ");

    // Create 'bookmarks' table
    $pdo->exec("
        CREATE TABLE bookmarks (
            user_id INTEGER,
            news_id INTEGER,
            PRIMARY KEY (user_id, news_id),
            FOREIGN KEY (user_id) REFERENCES users(id),
            FOREIGN KEY (news_id) REFERENCES news(id)
        )
    ");

    echo "Tables created successfully.\n";

    // --- Seed Data ---

    // 1. Users (password: 'password')
    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->execute(['student', password_hash('password', PASSWORD_DEFAULT)]);

    // 2. Categories
    $categories = ['Technology', 'Sports', 'Politics', 'Entertainment'];
    $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
    foreach ($categories as $cat) {
        $stmt->execute([$cat]);
    }

    // 3. News (Using locally downloaded images)
    $newsItems = [
        [
            'title' => 'The Future of AI in Web Development',
            'content' => 'Artificial intelligence is rapidly changing how we build and interact with web applications. From intelligent code completion to automated testing, AI tools are becoming indispensable for modern developers.',
            'image_url' => '/assets/img1.jpg',
            'category_id' => 1 // Technology
        ],
        [
            'title' => 'New JavaScript Framework Released',
            'content' => 'Yet another JavaScript framework has hit the scene, promising faster rendering times and a smaller bundle size. Developers are eager to test its capabilities against established giants like React and Vue.',
            'image_url' => '/assets/img2.jpg',
            'category_id' => 1 // Technology
        ],
        [
            'title' => 'Local Team Secures Championship Title',
            'content' => 'In a thrilling overtime victory, the city\'s beloved sports franchise finally brought home the championship trophy. Fans flooded the streets in celebration of the historic win.',
            'image_url' => '/assets/img3.jpg',
            'category_id' => 2 // Sports
        ],
        [
            'title' => 'Election Results Spark Debate',
            'content' => 'Recent election outcomes have resulted in divided opinions across the nation. Policy shifts are expected as the new administration outlines its initial agenda.',
            'image_url' => '/assets/img4.jpg',
            'category_id' => 3 // Politics
        ],
        [
            'title' => 'Blockbuster Movie Breaks Records',
            'content' => 'The highly anticipated summer blockbuster has shattered opening weekend box office records. Critics and audiences alike are praising the breathtaking visuals and compelling storyline.',
            'image_url' => '/assets/img5.jpg',
            'category_id' => 4 // Entertainment
        ]
    ];

    $stmt = $pdo->prepare("INSERT INTO news (title, content, image_url, category_id) VALUES (?, ?, ?, ?)");
    foreach ($newsItems as $news) {
        $stmt->execute([
            $news['title'],
            $news['content'],
            $news['image_url'],
            $news['category_id']
        ]);
    }

    echo "Database seeded successfully.\n";

} catch (\PDOException $e) {
    die("Database seeding failed: " . $e->getMessage());
}
