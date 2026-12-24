<?php
header('Content-Type: application/json');

$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';

echo json_encode([
    "status" => "sucesso",
    "mensagem" => "Usuário cadastrado"
]);
?>
