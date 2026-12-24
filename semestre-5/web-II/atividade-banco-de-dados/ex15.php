<?php
function validarInserir($nome, $idade) {
    if (empty($nome)) {
        return "Nome não pode estar vazio.";
    }
    if (!is_numeric($idade)) {
        return "Idade deve ser um número.";
    }

    $conn = new PDO("mysql:host=localhost;dbname=escola", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("INSERT INTO alunos (nome, idade) VALUES (:nome, :idade)");
    $stmt->execute([':nome' => $nome, ':idade' => $idade]);
    return "Aluno cadastrado com sucesso.";
}

// Exemplo: echo validarInserir("Ana", 19);
?>
