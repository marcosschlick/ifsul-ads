<?php
$conn = new PDO("mysql:host=localhost;dbname=escola", "root", "");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$nome = "João";
$idade = 21;

$stmt = $conn->prepare("INSERT INTO alunos (nome, idade) VALUES (:nome, :idade)");
$stmt->bindParam(':nome', $nome);
$stmt->bindParam(':idade', $idade);
$stmt->execute();

echo "Inserido com prepared statement.";
?>
