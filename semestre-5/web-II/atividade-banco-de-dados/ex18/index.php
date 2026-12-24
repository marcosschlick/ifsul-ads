<?php
require_once 'funcoes.php';

// Processar ações
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['cadastrar'])) {
        inserirAluno($_POST['nome'], $_POST['idade']);
    } elseif (isset($_POST['atualizar'])) {
        atualizarAluno($_POST['id'], $_POST['nome'], $_POST['idade']);
    }
    header("Location: index.php");
}

if (isset($_GET['deletar'])) {
    deletarAluno($_GET['deletar']);
    header("Location: index.php");
}

$alunos = listarAlunos();
?>
<!-- HTML com formulários e tabela -->
