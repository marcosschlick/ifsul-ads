<?php
session_start();

// Após cada operação, salvar mensagem:
// $_SESSION['mensagem'] = "Aluno cadastrado com sucesso!";
// $_SESSION['erro'] = "Falha ao cadastrar.";

// Exibir na view:
if (isset($_SESSION['mensagem'])) {
    echo "<div class='sucesso'>" . $_SESSION['mensagem'] . "</div>";
    unset($_SESSION['mensagem']);
}
if (isset($_SESSION['erro'])) {
    echo "<div class='erro'>" . $_SESSION['erro'] . "</div>";
    unset($_SESSION['erro']);
}
?>
