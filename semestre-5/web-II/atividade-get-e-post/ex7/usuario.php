<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>
    <h2>Dados do Usuário</h2>
    <?php
        $nome = $_POST['nome'] ?? '';
        $idade = $_POST['idade'] ?? '';
        echo "Nome: $nome <br>";
        echo "Idade: $idade";
    ?>
</body>
</html>
