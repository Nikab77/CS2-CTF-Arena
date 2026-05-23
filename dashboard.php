<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["player_id"])) {
    header("Location: index.html");
    exit();
}

$playerId = $_SESSION["player_id"];
$username = $_SESSION["username"];

$stmt = $pdo->prepare("SELECT score FROM players WHERE id = :id");
$stmt->execute([":id" => $playerId]);
$player = $stmt->fetch(PDO::FETCH_ASSOC);

$score = $player["score"] ?? 0;

$challenges = $pdo->prepare("
    SELECT c.*, 
    CASE WHEN s.is_correct = 1 THEN 1 ELSE 0 END AS solved
    FROM challenges c
    LEFT JOIN submissions s 
    ON c.id = s.challenge_id AND s.player_id = :player_id
    ORDER BY c.category, c.points ASC
");
$challenges->execute([':player_id' => $playerId]);
$challenges = $challenges->fetchAll(PDO::FETCH_ASSOC);

$totalChallenges = count($challenges);
$solvedCount = 0;
foreach ($challenges as $challenge) {
    if ($challenge["solved"]) $solvedCount++;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CTF Arena Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="dashboard-layout">

  <aside class="sidebar">
    <div class="logo">CTF<span>Arena</span></div>

    <div class="player-box">
      <p>Logged in as</p>
      <h3><?php echo htmlspecialchars($username); ?></h3>
    </div>

    <nav>
      <a class="active" href="dashboard.php">Challenges</a>
      <a href="#">Leaderboard</a>
      <a href="research_map.php" id="research-link">Research Map</a>
      <a href="logout.php">Logout</a>
    </nav>
  </aside>

  <main id="main-content" class="main-content">
    <!-- Existing dashboard content is now inside main-content for AJAX updates -->

    <div class="topbar">
      <div>
        <h1>Modern Web & AI CTF Arena</h1>
        <p>Exploit safe simulated vulnerabilities, capture flags, and build your CS2 assignment evidence.</p>
      </div>

      <div class="score-card">
        <span>Your Score</span>
        <strong><?php echo $score; ?></strong>
      </div>
    </div>

    <div class="stats-grid">
      <div class="stat-card">
        <span>Total Boxes</span>
        <strong><?php echo $totalChallenges; ?></strong>
      </div>

      <div class="stat-card">
        <span>Solved</span>
        <strong><?php echo $solvedCount; ?></strong>
      </div>

      <div class="stat-card">
        <span>Remaining</span>
        <strong><?php echo $totalChallenges - $solvedCount; ?></strong>
      </div>
    </div>

    <div class="section-title">
      <h2>Challenge Boxes</h2>
      <p>Each box has 2 hints and one hidden flag.</p>
    </div>

    <div class="challenge-grid">
      <?php foreach ($challenges as $challenge): ?>
        <a href="challenge.php?id=<?php echo $challenge['id']; ?>" class="challenge-card <?php echo $challenge['solved'] ? 'solved' : ''; ?>">
          <div class="card-top">
            <span class="category"><?php echo htmlspecialchars($challenge["category"]); ?></span>
            <span class="difficulty <?php echo strtolower($challenge["difficulty"]); ?>">
              <?php echo htmlspecialchars($challenge["difficulty"]); ?>
            </span>
          </div>

          <h3><?php echo htmlspecialchars($challenge["title"]); ?></h3>
          <p><?php echo htmlspecialchars($challenge["summary"]); ?></p>

          <div class="card-bottom">
            <span><?php echo $challenge["points"]; ?> pts</span>
            <strong><?php echo $challenge["solved"] ? "Solved ✅" : "Open Box →"; ?></strong>
          </div>
        </a>
      <?php endforeach; ?>
    </div>

  </main>
</div>

<script>
document.getElementById('research-link').addEventListener('click', function(e) {
    e.preventDefault();  // prevent default page reload
    fetch(this.href)
      .then(response => response.text())
      .then(html => {
          document.getElementById('main-content').innerHTML = html;
      })
      .catch(err => console.error('Error loading Research Map:', err));
});
</script>

</body>
</html>