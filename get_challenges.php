<?php
require_once 'db.php';
$rows = $pdo->query('SELECT * FROM challenges')->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($rows, JSON_PRETTY_PRINT);
?>
