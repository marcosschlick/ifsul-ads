<?php
require 'conexao.php';

function inserirDespesa($conn, $descricao, $valor, $tipo, $data) {
    $sql = "INSERT INTO despesas (descricao, valor, tipo, data) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$descricao, $valor, $tipo, $data]);
}

function listarDespesas($conn) {
    $sql = "SELECT * FROM despesas ORDER BY data DESC";
    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function buscarDespesa($conn, $id) {
    $sql = "SELECT * FROM despesas WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function atualizarDespesa($conn, $id, $descricao, $valor, $tipo, $data) {
    $sql = "UPDATE despesas SET descricao=?, valor=?, tipo=?, data=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$descricao, $valor, $tipo, $data, $id]);
}

function deletarDespesa($conn, $id) {
    $sql = "DELETE FROM despesas WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

function totalGasto($conn) {
    $sql = "SELECT SUM(valor) as total FROM despesas";
    $stmt = $conn->query($sql);
    return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] == 'inserir') {
        inserirDespesa($conn, $_POST['descricao'], $_POST['valor'], $_POST['tipo'], $_POST['data']);
        header("Location: despesas.php");
        exit;
    } elseif ($_POST['acao'] == 'atualizar') {
        atualizarDespesa($conn, $_POST['id'], $_POST['descricao'], $_POST['valor'], $_POST['tipo'], $_POST['data']);
        header("Location: despesas.php");
        exit;
    }
}
if (isset($_GET['deletar'])) {
    deletarDespesa($conn, $_GET['deletar']);
    header("Location: despesas.php");
    exit;
}
$despesas = listarDespesas($conn);
$editando = isset($_GET['editar']) ? buscarDespesa($conn, $_GET['editar']) : null;
?>
<!DOCTYPE html>
<html>
<body>
<h2>Controle de Despesas</h2>
<form method="POST">
    <input type="hidden" name="acao" value="<?php echo $editando ? 'atualizar' : 'inserir'; ?>">
    <?php if($editando): ?><input type="hidden" name="id" value="<?php echo $editando['id']; ?>"><?php endif; ?>
    Descrição: <input type="text" name="descricao" value="<?php echo $editando ? $editando['descricao'] : ''; ?>" required><br>
    Valor: <input type="number" step="0.01" name="valor" value="<?php echo $editando ? $editando['valor'] : ''; ?>" required><br>
    Tipo: <select name="tipo"><option value="fixa">Fixa</option><option value="variavel">Variável</option></select><br>
    Data: <input type="date" name="data" value="<?php echo $editando ? $editando['data'] : ''; ?>" required><br>
    <button type="submit"><?php echo $editando ? 'Atualizar' : 'Adicionar'; ?></button>
</form>
<hr>
<table border="1">
    <tr><th>Descrição</th><th>Valor</th><th>Tipo</th><th>Data</th><th>Ações</th></tr>
    <?php foreach($despesas as $d): ?>
    <tr>
        <td><?php echo $d['descricao']; ?></td>
        <td>R$ <?php echo $d['valor']; ?></td>
        <td><?php echo $d['tipo']; ?></td>
        <td><?php echo $d['data']; ?></td>
        <td><a href="?editar=<?php echo $d['id']; ?>">Editar</a> <a href="?deletar=<?php echo $d['id']; ?>">Excluir</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<p><strong>Total Gasto: R$ <?php echo totalGasto($conn); ?></strong></p>
</body>
</html>