<?php
session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit();
}

$action = $_POST["action"] ?? "";

if ($action === "register") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($username) || empty($password)) {
        die("Username and password are required. <a href='index.html'>Go back</a>");
    }

    if (strlen($username) < 3) {
        die("Username must be at least 3 characters. <a href='index.html'>Go back</a>");
    }

    if (strlen($password) < 6) {
        die("Password must be at least 6 characters. <a href='index.html'>Go back</a>");
    }

    try {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO players (username, password)
            VALUES (:username, :password)
        ");

        $stmt->execute([
            ":username" => $username,
            ":password" => $hashedPassword
        ]);

        echo "
        <script>
            alert('Registration successful. Please login.');
            window.location.href = 'index.html';
        </script>
        ";
        exit();

    } catch (PDOException $e) {
        die("Username already exists. <a href='index.html'>Go back</a>");
    }
}

if ($action === "login") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($username) || empty($password)) {
        die("Username and password are required. <a href='index.html'>Go back</a>");
    }

    $stmt = $pdo->prepare("SELECT * FROM players WHERE username = :username LIMIT 1");
    $stmt->execute([":username" => $username]);
    $player = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($player && password_verify($password, $player["password"])) {
        $_SESSION["player_id"] = $player["id"];
        $_SESSION["username"] = $player["username"];

        header("Location: dashboard.php");
        exit();
    }

    die("Invalid username or password. <a href='index.html'>Go back</a>");
}

die("Invalid request. <a href='index.html'>Go back</a>");
?>