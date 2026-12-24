<?php
require 'conexao.php';

function inserirPrato($conn, $nome, $descricao, $preco, $categoria) {
    $sql = "INSERT INTO cardapio (nome, descricao, preco, categoria) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$nome, $descricao, $preco, $categoria]);
}

function listarPratos($conn) {
    $sql = "SELECT * FROM cardapio ORDER BY categoria";
    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function buscarPrato($conn, $id) {
    $sql = "SELECT * FROM cardapio WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function atualizarPrato($conn, $id, $nome, $descricao, $preco, $categoria) {
    $sql = "UPDATE cardapio SET nome=?, descricao=?, preco=?, categoria=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$nome, $descricao, $preco, $categoria, $id]);
}

function deletarPrato($conn, $id) {
    $sql = "DELETE FROM cardapio WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] == 'inserir') {
        inserirPrato($conn, $_POST['nome'], $_POST['descricao'], $_POST['preco'], $_POST['categoria']);
        header("Location: cardapio.php");
        exit;
    } elseif ($_POST['acao'] == 'atualizar') {
        atualizarPrato($conn, $_POST['id'], $_POST['nome'], $_POST['descricao'], $_POST['preco'], $_POST['categoria']);
        header("Location: cardapio.php");
        exit;
    }
}
if (isset($_GET['deletar'])) {
    deletarPrato($conn, $_GET['deletar']);
    header("Location: cardapio.php");
    exit;
}
$pratos = listarPratos($conn);
$editando = isset($_GET['editar']) ? buscarPrato($conn, $_GET['editar']) : null;
?>
<!DOCTYPE html>
<html>
<body>
<h2>Cardápio Digital</h2>
<form method="POST">
    <input type="hidden" name="acao" value="<?php echo $editando ? 'atualizar' : 'inserir'; ?>">
    <?php if($editando): ?>
        <input type="hidden" name="id" value="<?php echo $editando['id']; ?>">
    <?php endif; ?>
    Nome: <input type="text" name="nome" value="<?php echo $editando ? $editando['nome'] : ''; ?>" required><br>
    Descrição: <textarea name="descricao"><?php echo $editando ? $editando['descricao'] : ''; ?></textarea><br>
    Preço: <input type="number" step="0.01" name="preco" value="<?php echo $editando ? $editando['preco'] : ''; ?>" required><br>
    Categoria: <input type="text" name="categoria" value="<?php echo $editando ? $editando['categoria'] : ''; ?>" required><br>
    <button type="submit"><?php echo $editando ? 'Atualizar' : 'Cadastrar'; ?></button>
</form>
<hr>
<?php
$categoriaAtual = '';
foreach ($pratos as $prato):
    if ($categoriaAtual != $prato['categoria']):
        $categoriaAtual = $prato['categoria'];
        echo "<h3>$categoriaAtual</h3>";
    endif;
    echo "<p><strong>{$prato['nome']}</strong> - {$prato['descricao']} - R$ {$prato['preco']} 
          <a href='?editar={$prato['id']}'>Editar</a> 
          <a href='?deletar={$prato['id']}' onclick='return confirm(\"Confirmar exclusão\")'>Excluir</a></p>";
endforeach;
?>
</body>
</html>