<?php
$nome = $_GET['nome'] ?? '';
$cidade = $_GET['cidade'] ?? '';

echo "Nome: $nome <br>";
echo "Cidade: $cidade";
echo json_encode(["mensagem" => "Ola, $nome, voce esta em $cidade"]);
?>
