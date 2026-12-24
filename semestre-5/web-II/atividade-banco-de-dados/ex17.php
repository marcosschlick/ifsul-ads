<?php
// CRUD completo usando PDO (tudo em um arquivo exemplo)
include 'conexao.php';

// Cadastro
if ($_POST && isset($_POST['cadastrar'])) {
    $stmt = $conn->prepare("INSERT INTO alunos (nome, idade) VALUES (?, ?)");
    $stmt->execute([$_POST['nome'], $_POST['idade']]);
    header("Location: index.php");
}

// Listagem
$stmt = $conn->query("SELECT * FROM alunos");
$alunos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Exclusão
if (isset($_GET['deletar'])) {
    $stmt = $conn->prepare("DELETE FROM alunos WHERE id = ?");
    $stmt->execute([$_GET['deletar']]);
    header("Location: index.php");
}

// Atualização
if ($_POST && isset($_POST['atualizar'])) {
    $stmt = $conn->prepare("UPDATE alunos SET nome=?, idade=? WHERE id=?");
    $stmt->execute([$_POST['nome'], $_POST['idade'], $_POST['id']]);
    header("Location: index.php");
}
?>
<!-- HTML para listagem, formulários de cadastro e edição -->
