<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Resultado POST</title>
</head>
<body>
    <h2>Dados recebidos (POST)</h2>
    <?php
        $nome = $_POST['nome'] ?? '';
        $cidade = $_POST['cidade'] ?? '';
        echo "Nome: $nome <br>";
        echo "Cidade: $cidade";
    ?>
</body>
</html>
