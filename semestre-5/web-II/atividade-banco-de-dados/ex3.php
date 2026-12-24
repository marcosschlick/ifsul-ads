<?php
$conn = new mysqli("localhost", "root", "", "escola");
if ($conn->connect_error) {
    die("Erro: " . $conn->connect_error);
}

$sql = "CREATE TABLE IF NOT EXISTS alunos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    idade INT NOT NULL
)";

if ($conn->query($sql) === TRUE) {
    echo "Tabela 'alunos' criada ou já existe.";
} else {
    echo "Erro: " . $conn->error;
}
$conn->close();
?>
