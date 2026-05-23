<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["player_id"])) {
    header("Location: index.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dashboard.php");
    exit();
}

$playerId = $_SESSION["player_id"];
$challengeId = $_POST["challenge_id"] ?? null;
$submittedFlag = trim($_POST["flag"] ?? "");

if (!$challengeId || empty($submittedFlag)) {
    $_SESSION["flag_message"] = "Please enter a flag.";
    $_SESSION["flag_message_type"] = "error";
    header("Location: challenge.php?id=" . $challengeId);
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM challenges WHERE id = :id LIMIT 1");
$stmt->execute([":id" => $challengeId]);
$challenge = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$challenge) {
    die("Challenge not found.");
}

$checkSolved = $pdo->prepare("
    SELECT * FROM submissions 
    WHERE player_id = :player_id 
    AND challenge_id = :challenge_id 
    AND is_correct = 1
");

$checkSolved->execute([
    ":player_id" => $playerId,
    ":challenge_id" => $challengeId
]);

if ($checkSolved->fetch()) {
    $_SESSION["flag_message"] = "You already solved this challenge.";
    $_SESSION["flag_message_type"] = "success";
    header("Location: challenge.php?id=" . $challengeId);
    exit();
}

$submittedHash = hash("sha256", $submittedFlag);
$isCorrect = hash_equals($challenge["flag_hash"], $submittedHash);

if ($isCorrect) {
    $insert = $pdo->prepare("
        INSERT OR REPLACE INTO submissions 
        (player_id, challenge_id, submitted_flag, is_correct)
        VALUES (:player_id, :challenge_id, :submitted_flag, 1)
    ");

    $insert->execute([
        ":player_id" => $playerId,
        ":challenge_id" => $challengeId,
        ":submitted_flag" => $submittedFlag
    ]);

    $updateScore = $pdo->prepare("
        UPDATE players 
        SET score = score + :points 
        WHERE id = :player_id
    ");

    $updateScore->execute([
        ":points" => $challenge["points"],
        ":player_id" => $playerId
    ]);

    $_SESSION["flag_message"] = "Correct flag! Points added ✅";
    $_SESSION["flag_message_type"] = "success";

} else {
    $insert = $pdo->prepare("
        INSERT INTO submissions 
        (player_id, challenge_id, submitted_flag, is_correct)
        VALUES (:player_id, :challenge_id, :submitted_flag, 0)
    ");

    try {
        $insert->execute([
            ":player_id" => $playerId,
            ":challenge_id" => $challengeId,
            ":submitted_flag" => $submittedFlag
        ]);
    } catch (PDOException $e) {
        // ignore duplicate wrong attempts
    }

    $_SESSION["flag_message"] = "Wrong flag. Try again ❌";
    $_SESSION["flag_message_type"] = "error";
}

header("Location: challenge.php?id=" . $challengeId);
exit();
?>