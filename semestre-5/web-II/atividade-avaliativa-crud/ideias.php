<?php
require 'conexao.php';

function inserirIdeia($conn, $titulo, $descricao, $dificuldade) {
    $sql = "INSERT INTO ideias (titulo, descricao, dificuldade) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$titulo, $descricao, $dificuldade]);
}

function listarIdeias($conn, $filtro = null) {
    $sql = "SELECT * FROM ideias";
    if ($filtro) $sql .= " WHERE dificuldade = '$filtro'";
    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function buscarIdeia($conn, $id) {
    $sql = "SELECT * FROM ideias WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function atualizarIdeia($conn, $id, $titulo, $descricao, $dificuldade) {
    $sql = "UPDATE ideias SET titulo=?, descricao=?, dificuldade=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$titulo, $descricao, $dificuldade, $id]);
}

function deletarIdeia($conn, $id) {
    $sql = "DELETE FROM ideias WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] == 'inserir') {
        inserirIdeia($conn, $_POST['titulo'], $_POST['descricao'], $_POST['dificuldade']);
        header("Location: ideias.php");
        exit;
    } elseif ($_POST['acao'] == 'atualizar') {
        atualizarIdeia($conn, $_POST['id'], $_POST['titulo'], $_POST['descricao'], $_POST['dificuldade']);
        header("Location: ideias.php");
        exit;
    }
}
if (isset($_GET['deletar'])) {
    deletarIdeia($conn, $_GET['deletar']);
    header("Location: ideias.php");
    exit;
}
$filtro = isset($_GET['dificuldade']) ? $_GET['dificuldade'] : null;
$ideias = listarIdeias($conn, $filtro);
$editando = isset($_GET['editar']) ? buscarIdeia($conn, $_GET['editar']) : null;
?>
<!DOCTYPE html>
<html>
<body>
<h2>Banco de Ideias</h2>
<form method="POST">
    <input type="hidden" name="acao" value="<?php echo $editando ? 'atualizar' : 'inserir'; ?>">
    <?php if($editando): ?><input type="hidden" name="id" value="<?php echo $editando['id']; ?>"><?php endif; ?>
    Título: <input type="text" name="titulo" value="<?php echo $editando ? $editando['titulo'] : ''; ?>" required><br>
    Descrição: <textarea name="descricao"><?php echo $editando ? $editando['descricao'] : ''; ?></textarea><br>
    Dificuldade: <select name="dificuldade"><option value="baixa">Baixa</option><option value="media">Média</option><option value="alta">Alta</option></select><br>
    <button type="submit"><?php echo $editando ? 'Atualizar' : 'Cadastrar'; ?></button>
</form>
<hr>
<a href="?">Todas</a> | <a href="?dificuldade=baixa">Baixa</a> | <a href="?dificuldade=media">Média</a> | <a href="?dificuldade=alta">Alta</a>
<?php foreach($ideias as $i): ?>
    <div>
        <strong><?php echo $i['titulo']; ?></strong> (<?php echo $i['dificuldade']; ?>) - <?php echo $i['descricao']; ?>
        <a href="?editar=<?php echo $i['id']; ?>">Editar</a> <a href="?deletar=<?php echo $i['id']; ?>">Excluir</a>
    </div>
<?php endforeach; ?>
</body>
</html>