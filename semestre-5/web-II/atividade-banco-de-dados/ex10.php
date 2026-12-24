<?php
function deletarAluno($id) {
    $conn = new mysqli("localhost", "root", "", "escola");
    if ($conn->connect_error) {
        return "Erro: " . $conn->connect_error;
    }
    $sql = "DELETE FROM alunos WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        $msg = "Aluno deletado com sucesso.";
    } else {
        $msg = "Erro: " . $conn->error;
    }
    $conn->close();
    return $msg;
}

// Exemplo: deletarAluno(1);
?>
