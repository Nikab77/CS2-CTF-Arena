<?php
require_once "db.php";

if (!isset($_GET['id'])) {
    die("No file specified.");
}

$id = (int)$_GET['id'];

// Get the file path from the database
$stmt = $pdo->prepare("SELECT file_path FROM challenges WHERE id = :id");
$stmt->execute([':id' => $id]);
$file = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$file) {
    die("File not found in database.");
}

$fullPath = __DIR__ . '/' . $file['file_path'];

// Check if file exists
if (!file_exists($fullPath)) {
    die("File does not exist on server.");
}

// Force download
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($fullPath) . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($fullPath));
readfile($fullPath);
exit;
?>