<?php
require 'conexao.php';

function inserirMusica($conn, $titulo, $artista, $duracao_seg) {
    $sql = "INSERT INTO playlist (titulo, artista, duracao_segundos) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$titulo, $artista, $duracao_seg]);
}

function listarMusicas($conn) {
    $sql = "SELECT * FROM playlist";
    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function buscarMusica($conn, $id) {
    $sql = "SELECT * FROM playlist WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function atualizarMusica($conn, $id, $titulo, $artista, $duracao_seg) {
    $sql = "UPDATE playlist SET titulo=?, artista=?, duracao_segundos=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$titulo, $artista, $duracao_seg, $id]);
}

function deletarMusica($conn, $id) {
    $sql = "DELETE FROM playlist WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

function tempoTotalPlaylist($conn) {
    $sql = "SELECT SUM(duracao_segundos) as total FROM playlist";
    $stmt = $conn->query($sql);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $segundos = $row['total'] ?? 0;
    $horas = floor($segundos / 3600);
    $minutos = floor(($segundos % 3600) / 60);
    $segundos_rest = $segundos % 60;
    return sprintf("%02d:%02d:%02d", $horas, $minutos, $segundos_rest);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] == 'inserir') {
        inserirMusica($conn, $_POST['titulo'], $_POST['artista'], $_POST['duracao']);
        header("Location: playlist.php");
        exit;
    } elseif ($_POST['acao'] == 'atualizar') {
        atualizarMusica($conn, $_POST['id'], $_POST['titulo'], $_POST['artista'], $_POST['duracao']);
        header("Location: playlist.php");
        exit;
    }
}
if (isset($_GET['deletar'])) {
    deletarMusica($conn, $_GET['deletar']);
    header("Location: playlist.php");
    exit;
}
$musicas = listarMusicas($conn);
$editando = isset($_GET['editar']) ? buscarMusica($conn, $_GET['editar']) : null;
?>
<!DOCTYPE html>
<html>
<body>
<h2>Playlist</h2>
<form method="POST">
    <input type="hidden" name="acao" value="<?php echo $editando ? 'atualizar' : 'inserir'; ?>">
    <?php if($editando): ?><input type="hidden" name="id" value="<?php echo $editando['id']; ?>"><?php endif; ?>
    Título: <input type="text" name="titulo" value="<?php echo $editando ? $editando['titulo'] : ''; ?>" required><br>
    Artista: <input type="text" name="artista" value="<?php echo $editando ? $editando['artista'] : ''; ?>" required><br>
    Duração (segundos): <input type="number" name="duracao" value="<?php echo $editando ? $editando['duracao_segundos'] : ''; ?>" required><br>
    <button type="submit"><?php echo $editando ? 'Atualizar' : 'Adicionar'; ?></button>
</form>
<hr>
<table border="1">
    <tr><th>Título</th><th>Artista</th><th>Duração</th><th>Ações</th></tr>
    <?php foreach($musicas as $m): ?>
    <tr>
        <td><?php echo $m['titulo']; ?></td>
        <td><?php echo $m['artista']; ?></td>
        <td><?php echo gmdate("i:s", $m['duracao_segundos']); ?></td>
        <td><a href="?editar=<?php echo $m['id']; ?>">Editar</a> | <a href="?deletar=<?php echo $m['id']; ?>" onclick="return confirm('Deletar?')">Excluir</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<p><strong>Tempo total da playlist: <?php echo tempoTotalPlaylist($conn); ?></strong></p>
</body>
</html>