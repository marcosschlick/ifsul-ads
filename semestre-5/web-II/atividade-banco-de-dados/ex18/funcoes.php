<?php
require_once 'conexao.php';

function listarAlunos() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM alunos");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function inserirAluno($nome, $idade) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO alunos (nome, idade) VALUES (?, ?)");
    return $stmt->execute([$nome, $idade]);
}

function atualizarAluno($id, $nome, $idade) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE alunos SET nome=?, idade=? WHERE id=?");
    return $stmt->execute([$nome, $idade, $id]);
}

function deletarAluno($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM alunos WHERE id=?");
    return $stmt->execute([$id]);
}
?>
