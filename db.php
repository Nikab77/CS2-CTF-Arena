<?php

$dbFolder = __DIR__ . "/database";

if (!is_dir($dbFolder)) {
    mkdir($dbFolder, 0777, true);
}

$dbPath = $dbFolder . "/ctf_players.db";

try {
    $pdo = new PDO("sqlite:" . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS players (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            score INTEGER DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS challenges (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            slug TEXT NOT NULL UNIQUE,
            title TEXT NOT NULL,
            category TEXT NOT NULL,
            difficulty TEXT NOT NULL,
            points INTEGER NOT NULL,
            summary TEXT NOT NULL,
            research_basis TEXT NOT NULL,
            description TEXT NOT NULL,
            hint1 TEXT NOT NULL,
            hint2 TEXT NOT NULL,
            flag_hash TEXT NOT NULL,
            file_path TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS submissions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            player_id INTEGER NOT NULL,
            challenge_id INTEGER NOT NULL,
            submitted_flag TEXT NOT NULL,
            is_correct INTEGER DEFAULT 0,
            submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE(player_id, challenge_id),
            FOREIGN KEY(player_id) REFERENCES players(id),
            FOREIGN KEY(challenge_id) REFERENCES challenges(id)
        )
    ");

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

?>