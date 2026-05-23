<?php
require_once "db.php";
session_start();

if (!isset($_SESSION['player_id'])) {
    header("Location: index.html");
    exit();
}

$playerId = $_SESSION['player_id'];

// Fetch all challenges and any solved info
$stmt = $pdo->prepare("
    SELECT c.id, c.title, c.category, c.points, c.difficulty, c.file_path,
    CASE WHEN s.is_correct = 1 THEN 1 ELSE 0 END AS solved
    FROM challenges c
    LEFT JOIN submissions s 
    ON c.id = s.challenge_id AND s.player_id = :player_id
    ORDER BY c.category, c.id
");
$stmt->execute([':player_id' => $playerId]);
$challenges = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CTF Research Map</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { font-family: sans-serif; background-color: #111827; color: #d1d5db; padding: 24px; }
        h1 { color: #00ffaa; margin-bottom: 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
        .card { background-color: #1f2937; border-radius: 12px; padding: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.5); }
        .card h2 { color: #70ffd7; margin-bottom: 8px; font-size: 18px; }
        .card p { margin: 4px 0; font-size: 14px; color: #b7c6d8; }
        .btn-download { display: inline-block; margin-top: 10px; padding: 8px 12px; background: linear-gradient(to right,#00ffaa,#00bfff); color: #000; font-weight: bold; border-radius: 8px; text-decoration: none; }
        .solved { color: #4ade80; font-weight: bold; margin-top: 6px; }
    </style>
</head>
<body>
    <h1>CTF Research Map</h1>
    <div class="grid">
        <?php foreach ($challenges as $c): ?>
            <div class="card">
                <h2><?php echo htmlspecialchars($c['title']); ?></h2>
                <p>Category: <?php echo htmlspecialchars($c['category']); ?></p>
                <p>Difficulty: <?php echo htmlspecialchars($c['difficulty']); ?></p>
                <p>Points: <?php echo htmlspecialchars($c['points']); ?></p>
                <a class="btn-download" href="download.php?id=<?php echo $c['id']; ?>">Download File</a>
                <?php if ($c['solved']): ?>
                    <div class="solved">✅ Solved</div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>