<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Resultado GET</title>
</head>
<body>
    <h2>Dados recebidos (GET)</h2>
    <?php
        $nome = $_GET['nome'] ?? '';
        $cidade = $_GET['cidade'] ?? '';
        echo "Nome: $nome <br>";
        echo "Cidade: $cidade";
    ?>
</body>
</html>
