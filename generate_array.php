<?php
require_once 'db.php';
$rows = $pdo->query('SELECT * FROM challenges')->fetchAll(PDO::FETCH_ASSOC);

echo "\$challenges = [\n";
foreach ($rows as $index => $row) {
    $num = $index + 1;
    echo "    [\n";
    echo "        \"slug\" => " . var_export($row["slug"], true) . ",\n";
    echo "        \"title\" => " . var_export($row["title"], true) . ",\n";
    echo "        \"category\" => " . var_export($row["category"], true) . ",\n";
    echo "        \"difficulty\" => " . var_export($row["difficulty"], true) . ",\n";
    echo "        \"points\" => " . var_export((int)$row["points"], true) . ",\n";
    echo "        \"summary\" => " . var_export($row["summary"], true) . ",\n";
    echo "        \"research_basis\" => " . var_export($row["research_basis"], true) . ",\n";
    echo "        \"description\" => " . var_export($row["description"], true) . ",\n";
    echo "        \"hint1\" => " . var_export($row["hint1"], true) . ",\n";
    echo "        \"hint2\" => " . var_export($row["hint2"], true) . ",\n";
    echo "        \"flag\" => \$flag{$num},\n";
    echo "        \"file_path\" => " . var_export($row["file_path"], true) . "\n";
    echo "    ]," . ($index < count($rows) - 1 ? "\n" : "\n];\n");
}
?>
