<?php
require 'conexao.php';

function inserirEntrega($conn, $destinatario, $endereco, $status) {
    $sql = "INSERT INTO entregas (destinatario, endereco, status) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$destinatario, $endereco, $status]);
}

function listarEntregas($conn, $status = null) {
    $sql = "SELECT * FROM entregas";
    if ($status) {
        $sql .= " WHERE status = '$status'";
    }
    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function buscarEntrega($conn, $id) {
    $sql = "SELECT * FROM entregas WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function atualizarStatusRapido($conn, $id, $status) {
    $sql = "UPDATE entregas SET status=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$status, $id]);
}

function deletarEntrega($conn, $id) {
    $sql = "DELETE FROM entregas WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] == 'inserir') {
        inserirEntrega($conn, $_POST['destinatario'], $_POST['endereco'], $_POST['status']);
        header("Location: entregas.php");
        exit;
    }
}
if (isset($_GET['mudar_status'])) {
    $novo = $_GET['status'] == 'pendente' ? 'entregue' : 'pendente';
    atualizarStatusRapido($conn, $_GET['mudar_status'], $novo);
    header("Location: entregas.php");
    exit;
}
if (isset($_GET['deletar'])) {
    deletarEntrega($conn, $_GET['deletar']);
    header("Location: entregas.php");
    exit;
}
$statusFiltro = isset($_GET['status_filtro']) ? $_GET['status_filtro'] : null;
$entregas = listarEntregas($conn, $statusFiltro);
?>
<!DOCTYPE html>
<html>
<body>
<h2>Controle de Entregas</h2>
<form method="POST">
    <input type="hidden" name="acao" value="inserir">
    Destinatário: <input type="text" name="destinatario" required><br>
    Endereço: <input type="text" name="endereco" required><br>
    Status: <select name="status"><option value="pendente">Pendente</option><option value="entregue">Entregue</option></select><br>
    <button type="submit">Cadastrar</button>
</form>
<hr>
<a href="?">Todas</a> | <a href="?status_filtro=pendente">Pendentes</a> | <a href="?status_filtro=entregue">Entregues</a>
<table border="1">
    <tr><th>Destinatário</th><th>Endereço</th><th>Status</th><th>Ações</th></tr>
    <?php foreach($entregas as $e): ?>
    <tr>
        <td><?php echo $e['destinatario']; ?></td>
        <td><?php echo $e['endereco']; ?></td>
        <td><?php echo $e['status']; ?></td>
        <td>
            <a href="?mudar_status=<?php echo $e['id']; ?>&status=<?php echo $e['status']; ?>">Mudar Status</a>
            <a href="?deletar=<?php echo $e['id']; ?>" onclick="return confirm('Excluir?')">Excluir</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>