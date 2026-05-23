<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["player_id"])) {
    header("Location: index.html");
    exit();
}

$playerId = $_SESSION["player_id"];
$challengeId = $_GET["id"] ?? null;

if (!$challengeId) {
    header("Location: dashboard.php");
    exit();
}

$stmt = $pdo->prepare("
    SELECT c.*, 
    CASE WHEN s.is_correct = 1 THEN 1 ELSE 0 END AS solved
    FROM challenges c
    LEFT JOIN submissions s 
    ON c.id = s.challenge_id AND s.player_id = :player_id
    WHERE c.id = :challenge_id
    LIMIT 1
");

$stmt->execute([
    ":player_id" => $playerId,
    ":challenge_id" => $challengeId
]);

$challenge = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$challenge) {
    die("Challenge not found.");
}

$message = $_SESSION["flag_message"] ?? "";
$messageType = $_SESSION["flag_message_type"] ?? "";

unset($_SESSION["flag_message"]);
unset($_SESSION["flag_message_type"]);

$visibleFragments = [
    "weak-cookie-session" => "CTF{cookie_",
    "admin-session-replay" => "CTF{jwt_",
    "binary-xor-vault" => "CTF{xored_",
    "format-crash-leak" => "CTF{fragmented_",
    "weak-md5-hash" => "CTF{",
    "tiny-rsa-break" => "CTF{weak_rsa_small_key_",
    "metadata-stego" => "CTF{metadata_",
    "layered-stego-payload" => "CTF{layered_",
    "prompt-injection" => "CTF{prompt_",
    "docker-volume-leak" => "CTF{docker_"
];

$visibleFragment = $visibleFragments[$challenge["slug"]] ?? "CTF{";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($challenge["title"]); ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="challenge-page">

  <a href="dashboard.php" class="back-link">← Back to Dashboard</a>

  <div class="challenge-hero">
    <div>
      <span class="category"><?php echo htmlspecialchars($challenge["category"]); ?></span>
      <h1><?php echo htmlspecialchars($challenge["title"]); ?></h1>
      <p><?php echo htmlspecialchars($challenge["summary"]); ?></p>
    </div>

    <div class="points-box">
      <span>Points</span>
      <strong><?php echo htmlspecialchars($challenge["points"]); ?></strong>
    </div>
  </div>

  <?php if ($message): ?>
    <div class="message <?php echo htmlspecialchars($messageType); ?>">
      <?php echo htmlspecialchars($message); ?>
    </div>
  <?php endif; ?>

  <?php if ($challenge["solved"]): ?>
    <div class="message success">You already solved this box ✅</div>
  <?php endif; ?>

  <div class="challenge-detail-grid">

    <!-- LEFT CARD -->
    <div class="detail-card">
      <h2>Box Description</h2>
      <p><?php echo nl2br(htmlspecialchars($challenge["description"])); ?></p>

      <h2>Research-Based Scenario</h2>
      <p><?php echo nl2br(htmlspecialchars($challenge["research_basis"])); ?></p>

      <div class="visible-flag-box">
        <h2>Visible Flag Fragment</h2>
        <code><?php echo htmlspecialchars($visibleFragment); ?></code>
        <p>Find the remaining part from the challenge file and submit the complete flag.</p>
      </div>

      <?php if (!empty($challenge["file_path"])): ?>
        <a class="download-btn" href="download.php?id=<?php echo htmlspecialchars($challenge['id']); ?>">
          Download Challenge Artifact
        </a>
      <?php endif; ?>
    </div>

    <!-- RIGHT CARD -->
    <div class="detail-card">
      <h2>Hints</h2>

      <div class="hint-warning">
        Hints are locked. Try solving the challenge first before revealing them.
      </div>

      <button class="hint-btn" id="hint1Btn" type="button" onclick="revealHintOne()">
        Reveal Hint 1
      </button>

      <div id="hint1" class="hint-box hidden-hint">
        <?php echo htmlspecialchars($challenge["hint1"]); ?>
      </div>

      <button class="hint-btn locked-button" id="hint2Btn" type="button" onclick="revealHintTwo()" disabled>
        Hint 2 Locked
      </button>

      <div id="hint2" class="hint-box hidden-hint">
        <?php echo htmlspecialchars($challenge["hint2"]); ?>
      </div>

      <h2>Submit Flag</h2>

      <form action="submit_flag.php" method="POST" class="flag-form">
        <input type="hidden" name="challenge_id" value="<?php echo htmlspecialchars($challenge["id"]); ?>">
        <input type="text" name="flag" placeholder="CTF{your_flag_here}" required>
        <button type="submit" class="main-btn">Submit Flag</button>
      </form>
    </div>

  </div>

</div>

<script src="assets/app.js?v=20"></script>
</body>
</html>