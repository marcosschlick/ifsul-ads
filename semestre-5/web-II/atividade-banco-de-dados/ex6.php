<?php
function inserirAluno($nome, $idade) {
    $conn = new mysqli("localhost", "root", "", "escola");
    if ($conn->connect_error) {
        return "Erro de conexão: " . $conn->connect_error;
    }
    $sql = "INSERT INTO alunos (nome, idade) VALUES ('$nome', $idade)";
    if ($conn->query($sql) === TRUE) {
        $msg = "Aluno inserido com sucesso.";
    } else {
        $msg = "Erro: " . $conn->error;
    }
    $conn->close();
    return $msg;
}

// Exemplo de uso:
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $idade = $_POST['idade'];
    echo inserirAluno($nome, $idade);
}
?>
