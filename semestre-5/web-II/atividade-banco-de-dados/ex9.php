<?php
function atualizarAluno($id, $nome, $idade) {
    $conn = new mysqli("localhost", "root", "", "escola");
    if ($conn->connect_error) {
        return "Erro: " . $conn->connect_error;
    }
    $sql = "UPDATE alunos SET nome='$nome', idade=$idade WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        $msg = "Aluno atualizado com sucesso.";
    } else {
        $msg = "Erro: " . $conn->error;
    }
    $conn->close();
    return $msg;
}

// Exemplo: atualizarAluno(1, "Maria", 22);
?>
