<?php
require 'conexao.php';

function inserirPet($conn, $nome, $especie, $idade, $tutor) {
    $sql = "INSERT INTO pets (nome, especie, idade, tutor) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$nome, $especie, $idade, $tutor]);
}

function listarPets($conn) {
    $sql = "SELECT * FROM pets ORDER BY idade ASC";
    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function buscarPet($conn, $id) {
    $sql = "SELECT * FROM pets WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function atualizarPet($conn, $id, $nome, $especie, $idade, $tutor) {
    $sql = "UPDATE pets SET nome=?, especie=?, idade=?, tutor=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$nome, $especie, $idade, $tutor, $id]);
}

function deletarPet($conn, $id) {
    $sql = "DELETE FROM pets WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] == 'inserir') {
        inserirPet($conn, $_POST['nome'], $_POST['especie'], $_POST['idade'], $_POST['tutor']);
        header("Location: pets.php");
        exit;
    } elseif ($_POST['acao'] == 'atualizar') {
        atualizarPet($conn, $_POST['id'], $_POST['nome'], $_POST['especie'], $_POST['idade'], $_POST['tutor']);
        header("Location: pets.php");
        exit;
    }
}
if (isset($_GET['deletar'])) {
    deletarPet($conn, $_GET['deletar']);
    header("Location: pets.php");
    exit;
}
$pets = listarPets($conn);
$editando = isset($_GET['editar']) ? buscarPet($conn, $_GET['editar']) : null;
?>
<!DOCTYPE html>
<html>
<body>
<h2>Cadastro de Pets</h2>
<form method="POST">
    <input type="hidden" name="acao" value="<?php echo $editando ? 'atualizar' : 'inserir'; ?>">
    <?php if($editando): ?><input type="hidden" name="id" value="<?php echo $editando['id']; ?>"><?php endif; ?>
    Nome: <input type="text" name="nome" value="<?php echo $editando ? $editando['nome'] : ''; ?>" required><br>
    Espécie: <input type="text" name="especie" value="<?php echo $editando ? $editando['especie'] : ''; ?>" required><br>
    Idade: <input type="number" name="idade" value="<?php echo $editando ? $editando['idade'] : ''; ?>" required><br>
    Tutor: <input type="text" name="tutor" value="<?php echo $editando ? $editando['tutor'] : ''; ?>" required><br>
    <button type="submit"><?php echo $editando ? 'Atualizar' : 'Cadastrar'; ?></button>
</form>
<hr>
<table border="1">
    <tr><th>Nome</th><th>Espécie</th><th>Idade</th><th>Tutor</th><th>Ações</th></tr>
    <?php foreach($pets as $p): ?>
    <tr><td><?php echo $p['nome']; ?></td><td><?php echo $p['especie']; ?></td><td><?php echo $p['idade']; ?></td><td><?php echo $p['tutor']; ?></td><td><a href="?editar=<?php echo $p['id']; ?>">Editar</a> <a href="?deletar=<?php echo $p['id']; ?>">Excluir</a></td></tr>
    <?php endforeach; ?>
</table>
</body>
</html>