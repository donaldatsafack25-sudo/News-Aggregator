<?php
// Function to connect to the SQLite database
function getDbConnection() {
    $dbPath = __DIR__ . '/db.sqlite';
    try {
        $pdo = new PDO("sqlite:$dbPath");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // Setting default fetch mode
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (\PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}
