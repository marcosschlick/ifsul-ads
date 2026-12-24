<?php
header('Content-Type: application/json');

$a = $_GET['a'] ?? 0;
$b = $_GET['b'] ?? 0;

echo json_encode([
    "resultado" => $a + $b
]);
?>
