<?php
require 'conexao.php';

function inserirFeedback($conn, $mensagem, $nota) {
    $sql = "INSERT INTO feedback (mensagem, nota) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$mensagem, $nota]);
}

function listarFeedbacks($conn) {
    $sql = "SELECT * FROM feedback";
    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function buscarFeedback($conn, $id) {
    $sql = "SELECT * FROM feedback WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function atualizarFeedback($conn, $id, $mensagem, $nota) {
    $sql = "UPDATE feedback SET mensagem=?, nota=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$mensagem, $nota, $id]);
}

function deletarFeedback($conn, $id) {
    $sql = "DELETE FROM feedback WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

function mediaNotas($conn) {
    $sql = "SELECT AVG(nota) as media FROM feedback";
    $stmt = $conn->query($sql);
    return round($stmt->fetch(PDO::FETCH_ASSOC)['media'] ?? 0, 2);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] == 'inserir') {
        inserirFeedback($conn, $_POST['mensagem'], $_POST['nota']);
        header("Location: feedback.php");
        exit;
    } elseif ($_POST['acao'] == 'atualizar') {
        atualizarFeedback($conn, $_POST['id'], $_POST['mensagem'], $_POST['nota']);
        header("Location: feedback.php");
        exit;
    }
}
if (isset($_GET['deletar'])) {
    deletarFeedback($conn, $_GET['deletar']);
    header("Location: feedback.php");
    exit;
}
$feedbacks = listarFeedbacks($conn);
$editando = isset($_GET['editar']) ? buscarFeedback($conn, $_GET['editar']) : null;
?>
<!DOCTYPE html>
<html>
<body>
<h2>Feedback Anônimo</h2>
<form method="POST">
    <input type="hidden" name="acao" value="<?php echo $editando ? 'atualizar' : 'inserir'; ?>">
    <?php if($editando): ?><input type="hidden" name="id" value="<?php echo $editando['id']; ?>"><?php endif; ?>
    Mensagem: <textarea name="mensagem" required><?php echo $editando ? $editando['mensagem'] : ''; ?></textarea><br>
    Nota (1 a 5): <input type="number" name="nota" min="1" max="5" value="<?php echo $editando ? $editando['nota'] : ''; ?>" required><br>
    <button type="submit"><?php echo $editando ? 'Atualizar' : 'Enviar'; ?></button>
</form>
<hr>
<p><strong>Média das notas: <?php echo mediaNotas($conn); ?></strong></p>
<?php foreach($feedbacks as $f): ?>
    <div>
        <p>Nota: <?php echo $f['nota']; ?> - Mensagem: <?php echo $f['mensagem']; ?>
        <a href="?editar=<?php echo $f['id']; ?>">Editar</a>
        <a href="?deletar=<?php echo $f['id']; ?>">Excluir</a></p>
    </div>
<?php endforeach; ?>
</body>
</html>