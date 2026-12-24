<?php
$conn = new mysqli("localhost", "root", "", "escola");
if ($conn->connect_error) {
    die("Erro: " . $conn->connect_error);
}

$sql = "INSERT INTO alunos (nome, idade) VALUES ('João Silva', 20)";
if ($conn->query($sql) === TRUE) {
    echo "Aluno inserido manualmente com sucesso.";
} else {
    echo "Erro: " . $conn->error;
}
$conn->close();
?>
