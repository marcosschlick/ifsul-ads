<?php
require 'conexao.php';

function inserirFilme($conn, $nome, $genero, $status) {
    $sql = "INSERT INTO filmes (nome, genero, status) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$nome, $genero, $status]);
}

function listarFilmes($conn, $filtro = null) {
    $sql = "SELECT * FROM filmes";
    if ($filtro == 'nao_assistidos') {
        $sql .= " WHERE status = 'nao_assistido'";
    }
    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function buscarFilme($conn, $id) {
    $sql = "SELECT * FROM filmes WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function atualizarFilme($conn, $id, $nome, $genero, $status) {
    $sql = "UPDATE filmes SET nome=?, genero=?, status=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$nome, $genero, $status, $id]);
}

function marcarAssistido($conn, $id) {
    $sql = "UPDATE filmes SET status='assistido' WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

function deletarFilme($conn, $id) {
    $sql = "DELETE FROM filmes WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] == 'inserir') {
        inserirFilme($conn, $_POST['nome'], $_POST['genero'], $_POST['status']);
        header("Location: filmes.php");
        exit;
    } elseif ($_POST['acao'] == 'atualizar') {
        atualizarFilme($conn, $_POST['id'], $_POST['nome'], $_POST['genero'], $_POST['status']);
        header("Location: filmes.php");
        exit;
    }
}
if (isset($_GET['assistir'])) {
    marcarAssistido($conn, $_GET['assistir']);
    header("Location: filmes.php");
    exit;
}
if (isset($_GET['deletar'])) {
    deletarFilme($conn, $_GET['deletar']);
    header("Location: filmes.php");
    exit;
}
$filtro = isset($_GET['filtro']) ? $_GET['filtro'] : null;
$filmes = listarFilmes($conn, $filtro);
$editando = isset($_GET['editar']) ? buscarFilme($conn, $_GET['editar']) : null;
?>
<!DOCTYPE html>
<html>
<body>
<h2>Lista de Filmes</h2>
<a href="?">Todos</a> | <a href="?filtro=nao_assistidos">Não assistidos</a>
<form method="POST">
    <input type="hidden" name="acao" value="<?php echo $editando ? 'atualizar' : 'inserir'; ?>">
    <?php if($editando): ?><input type="hidden" name="id" value="<?php echo $editando['id']; ?>"><?php endif; ?>
    Nome: <input type="text" name="nome" value="<?php echo $editando ? $editando['nome'] : ''; ?>" required><br>
    Gênero: <input type="text" name="genero" value="<?php echo $editando ? $editando['genero'] : ''; ?>" required><br>
    Status: 
    <select name="status">
        <option value="nao_assistido" <?php echo ($editando && $editando['status']=='nao_assistido')?'selected':''; ?>>Não assistido</option>
        <option value="assistido" <?php echo ($editando && $editando['status']=='assistido')?'selected':''; ?>>Assistido</option>
    </select><br>
    <button type="submit"><?php echo $editando ? 'Atualizar' : 'Adicionar'; ?></button>
</form>
<hr>
<?php foreach($filmes as $f): ?>
    <div>
        <strong><?php echo $f['nome']; ?></strong> (<?php echo $f['genero']; ?>) - <?php echo $f['status']; ?>
        <?php if($f['status'] == 'nao_assistido'): ?>
            <a href="?assistir=<?php echo $f['id']; ?>">Marcar Assistido</a>
        <?php endif; ?>
        <a href="?editar=<?php echo $f['id']; ?>">Editar</a>
        <a href="?deletar=<?php echo $f['id']; ?>" onclick="return confirm('Excluir?')">Excluir</a>
    </div>
<?php endforeach; ?>
</body>
</html>