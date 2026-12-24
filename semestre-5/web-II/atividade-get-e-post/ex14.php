<?php
header('Content-Type: application/json');

echo json_encode([
    "nome" => "Bruno",
    "data" => date("d/m/Y")
]);
?>
