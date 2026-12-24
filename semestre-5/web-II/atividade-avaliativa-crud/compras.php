<?php
require 'conexao.php';

function inserirProduto($conn, $produto, $quantidade) {
    $sql = "INSERT INTO compras (produto, quantidade) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$produto, $quantidade]);
}

function listarProdutos($conn) {
    $sql = "SELECT * FROM compras";
    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function buscarProduto($conn, $id) {
    $sql = "SELECT * FROM compras WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function atualizarProduto($conn, $id, $produto, $quantidade, $comprado) {
    $sql = "UPDATE compras SET produto=?, quantidade=?, comprado=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$produto, $quantidade, $comprado, $id]);
}

function marcarComprado($conn, $id) {
    $sql = "UPDATE compras SET comprado='sim' WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

function deletarProduto($conn, $id) {
    $sql = "DELETE FROM compras WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

function totalPendentes($conn) {
    $sql = "SELECT COUNT(*) as pendentes FROM compras WHERE comprado='nao'";
    $stmt = $conn->query($sql);
    return $stmt->fetch(PDO::FETCH_ASSOC)['pendentes'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] == 'inserir') {
        inserirProduto($conn, $_POST['produto'], $_POST['quantidade']);
        header("Location: compras.php");
        exit;
    } elseif ($_POST['acao'] == 'atualizar') {
        atualizarProduto($conn, $_POST['id'], $_POST['produto'], $_POST['quantidade'], $_POST['comprado']);
        header("Location: compras.php");
        exit;
    }
}
if (isset($_GET['comprar'])) {
    marcarComprado($conn, $_GET['comprar']);
    header("Location: compras.php");
    exit;
}
if (isset($_GET['deletar'])) {
    deletarProduto($conn, $_GET['deletar']);
    header("Location: compras.php");
    exit;
}
$produtos = listarProdutos($conn);
$editando = isset($_GET['editar']) ? buscarProduto($conn, $_GET['editar']) : null;
?>
<!DOCTYPE html>
<html>
<body>
<h2>Lista de Compras</h2>
<form method="POST">
    <input type="hidden" name="acao" value="<?php echo $editando ? 'atualizar' : 'inserir'; ?>">
    <?php if($editando): ?><input type="hidden" name="id" value="<?php echo $editando['id']; ?>"><?php endif; ?>
    Produto: <input type="text" name="produto" value="<?php echo $editando ? $editando['produto'] : ''; ?>" required><br>
    Quantidade: <input type="number" name="quantidade" value="<?php echo $editando ? $editando['quantidade'] : 1; ?>" required><br>
    <?php if($editando): ?>
        Comprado: <select name="comprado"><option value="nao">Não</option><option value="sim">Sim</option></select><br>
    <?php endif; ?>
    <button type="submit"><?php echo $editando ? 'Atualizar' : 'Adicionar'; ?></button>
</form>
<hr>
<p><strong>Itens pendentes: <?php echo totalPendentes($conn); ?></strong></p>
<ul>
<?php foreach($produtos as $p): ?>
    <li>
        <?php echo $p['produto']; ?> - <?php echo $p['quantidade']; ?> un. 
        (<?php echo $p['comprado']; ?>)
        <?php if($p['comprado'] == 'nao'): ?>
            <a href="?comprar=<?php echo $p['id']; ?>">Marcar Comprado</a>
        <?php endif; ?>
        <a href="?editar=<?php echo $p['id']; ?>">Editar</a>
        <a href="?deletar=<?php echo $p['id']; ?>">Excluir</a>
    </li>
<?php endforeach; ?>
</ul>
</body>
</html>