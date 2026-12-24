<?php
require 'conexao.php';

function inserirJogador($conn, $nome, $pontuacao) {
    $sql = "INSERT INTO ranking (nome, pontuacao) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$nome, $pontuacao]);
}

function listarRanking($conn) {
    $sql = "SELECT * FROM ranking ORDER BY pontuacao DESC";
    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function buscarJogador($conn, $id) {
    $sql = "SELECT * FROM ranking WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function atualizarJogador($conn, $id, $nome, $pontuacao) {
    $sql = "UPDATE ranking SET nome=?, pontuacao=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$nome, $pontuacao, $id]);
}

function deletarJogador($conn, $id) {
    $sql = "DELETE FROM ranking WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

function top5($conn) {
    $sql = "SELECT * FROM ranking ORDER BY pontuacao DESC LIMIT 5";
    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] == 'inserir') {
        inserirJogador($conn, $_POST['nome'], $_POST['pontuacao']);
        header("Location: ranking.php");
        exit;
    } elseif ($_POST['acao'] == 'atualizar') {
        atualizarJogador($conn, $_POST['id'], $_POST['nome'], $_POST['pontuacao']);
        header("Location: ranking.php");
        exit;
    }
}
if (isset($_GET['deletar'])) {
    deletarJogador($conn, $_GET['deletar']);
    header("Location: ranking.php");
    exit;
}
$ranking = listarRanking($conn);
$top = top5($conn);
$editando = isset($_GET['editar']) ? buscarJogador($conn, $_GET['editar']) : null;
?>
<!DOCTYPE html>
<html>
<body>
<h2>Ranking de Pontuação</h2>
<form method="POST">
    <input type="hidden" name="acao" value="<?php echo $editando ? 'atualizar' : 'inserir'; ?>">
    <?php if($editando): ?><input type="hidden" name="id" value="<?php echo $editando['id']; ?>"><?php endif; ?>
    Nome: <input type="text" name="nome" value="<?php echo $editando ? $editando['nome'] : ''; ?>" required><br>
    Pontuação: <input type="number" name="pontuacao" value="<?php echo $editando ? $editando['pontuacao'] : ''; ?>" required><br>
    <button type="submit"><?php echo $editando ? 'Atualizar' : 'Adicionar'; ?></button>
</form>
<hr>
<h3>TOP 5</h3>
<ol>
<?php foreach($top as $t): ?>
    <li><?php echo $t['nome']; ?> - <?php echo $t['pontuacao']; ?> pts</li>
<?php endforeach; ?>
</ol>
<h3>Ranking Completo</h3>
<table border="1">
    <tr><th>Posição</th><th>Nome</th><th>Pontuação</th><th>Ações</th></tr>
    <?php $pos=1; foreach($ranking as $r): ?>
    <tr>
        <td><?php echo $pos++; ?></td>
        <td><?php echo $r['nome']; ?></td>
        <td><?php echo $r['pontuacao']; ?></td>
        <td><a href="?editar=<?php echo $r['id']; ?>">Editar</a> <a href="?deletar=<?php echo $r['id']; ?>">Excluir</a></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>