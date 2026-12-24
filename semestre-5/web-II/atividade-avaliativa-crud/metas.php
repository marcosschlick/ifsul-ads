<?php
require 'conexao.php';

function inserirMeta($conn, $meta, $prazo, $progresso) {
    $sql = "INSERT INTO metas (meta, prazo, progresso) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$meta, $prazo, $progresso]);
}

function listarMetas($conn) {
    $sql = "SELECT * FROM metas ORDER BY prazo";
    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function buscarMeta($conn, $id) {
    $sql = "SELECT * FROM metas WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function atualizarMeta($conn, $id, $meta, $prazo, $status, $progresso) {
    $sql = "UPDATE metas SET meta=?, prazo=?, status=?, progresso=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$meta, $prazo, $status, $progresso, $id]);
}

function deletarMeta($conn, $id) {
    $sql = "DELETE FROM metas WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

function estaAtrasado($prazo, $status) {
    if ($status == 'concluida') return false;
    return (strtotime($prazo) < time());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] == 'inserir') {
        inserirMeta($conn, $_POST['meta'], $_POST['prazo'], $_POST['progresso']);
        header("Location: metas.php");
        exit;
    } elseif ($_POST['acao'] == 'atualizar') {
        atualizarMeta($conn, $_POST['id'], $_POST['meta'], $_POST['prazo'], $_POST['status'], $_POST['progresso']);
        header("Location: metas.php");
        exit;
    }
}
if (isset($_GET['deletar'])) {
    deletarMeta($conn, $_GET['deletar']);
    header("Location: metas.php");
    exit;
}
$metas = listarMetas($conn);
$editando = isset($_GET['editar']) ? buscarMeta($conn, $_GET['editar']) : null;
?>
<!DOCTYPE html>
<html>
<body>
<h2>Metas Pessoais</h2>
<form method="POST">
    <input type="hidden" name="acao" value="<?php echo $editando ? 'atualizar' : 'inserir'; ?>">
    <?php if($editando): ?><input type="hidden" name="id" value="<?php echo $editando['id']; ?>"><?php endif; ?>
    Meta: <input type="text" name="meta" value="<?php echo $editando ? $editando['meta'] : ''; ?>" required><br>
    Prazo: <input type="date" name="prazo" value="<?php echo $editando ? $editando['prazo'] : ''; ?>" required><br>
    Status: <select name="status"><option value="pendente">Pendente</option><option value="concluida">Concluída</option></select><br>
    Progresso (%): <input type="number" name="progresso" min="0" max="100" value="<?php echo $editando ? $editando['progresso'] : 0; ?>" required><br>
    <button type="submit"><?php echo $editando ? 'Atualizar' : 'Adicionar'; ?></button>
</form>
<hr>
<h3>Metas Concluídas</h3>
<?php foreach($metas as $m): if($m['status']=='concluida'): ?>
    <div>✅ <?php echo $m['meta']; ?> - Progresso <?php echo $m['progresso']; ?>% 
    <a href="?editar=<?php echo $m['id']; ?>">Editar</a> <a href="?deletar=<?php echo $m['id']; ?>">Excluir</a></div>
<?php endif; endforeach; ?>
<h3>Metas Pendentes</h3>
<?php foreach($metas as $m): if($m['status']=='pendente'): 
    $atrasado = estaAtrasado($m['prazo'], $m['status']);
?>
    <div><?php echo $atrasado ? '⚠️ ATRASADA - ' : ''; ?> 
    <?php echo $m['meta']; ?> (Prazo: <?php echo $m['prazo']; ?>) - Progresso <?php echo $m['progresso']; ?>%
    <a href="?editar=<?php echo $m['id']; ?>">Editar</a> <a href="?deletar=<?php echo $m['id']; ?>">Excluir</a></div>
<?php endif; endforeach; ?>
</body>
</html>