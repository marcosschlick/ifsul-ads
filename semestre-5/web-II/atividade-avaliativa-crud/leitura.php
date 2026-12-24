<?php
require 'conexao.php';

function inserirLivro($conn, $livro, $pag_total) {
    $sql = "INSERT INTO leitura (livro, paginas_totais) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$livro, $pag_total]);
}

function listarLivros($conn) {
    $sql = "SELECT * FROM leitura";
    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function buscarLivro($conn, $id) {
    $sql = "SELECT * FROM leitura WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function atualizarProgresso($conn, $id, $paginas_lidas) {
    $sql = "UPDATE leitura SET paginas_lidas = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$paginas_lidas, $id]);
}

function deletarLeitura($conn, $id) {
    $sql = "DELETE FROM leitura WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

function percentualLeitura($pag_lidas, $pag_total) {
    return ($pag_total > 0) ? round(($pag_lidas / $pag_total) * 100, 1) : 0;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] == 'inserir') {
        inserirLivro($conn, $_POST['livro'], $_POST['paginas_totais']);
        header("Location: leitura.php");
        exit;
    } elseif ($_POST['acao'] == 'atualizar_progresso') {
        atualizarProgresso($conn, $_POST['id'], $_POST['paginas_lidas']);
        header("Location: leitura.php");
        exit;
    }
}
if (isset($_GET['deletar'])) {
    deletarLeitura($conn, $_GET['deletar']);
    header("Location: leitura.php");
    exit;
}
$livros = listarLivros($conn);
?>
<!DOCTYPE html>
<html>
<body>
<h2>Registro de Leitura</h2>
<form method="POST">
    <input type="hidden" name="acao" value="inserir">
    Livro: <input type="text" name="livro" required><br>
    Páginas totais: <input type="number" name="paginas_totais" required><br>
    <button type="submit">Adicionar Livro</button>
</form>
<hr>
<table border="1">
    <tr><th>Livro</th><th>Páginas Totais</th><th>Páginas Lidas</th><th>% Lido</th><th>Atualizar</th><th>Excluir</th></tr>
    <?php foreach($livros as $l): 
        $percent = percentualLeitura($l['paginas_lidas'], $l['paginas_totais']);
    ?>
    <tr>
        <td><?php echo $l['livro']; ?></td>
        <td><?php echo $l['paginas_totais']; ?></td>
        <td><?php echo $l['paginas_lidas']; ?></td>
        <td><?php echo $percent; ?>%</td>
        <td>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="acao" value="atualizar_progresso">
                <input type="hidden" name="id" value="<?php echo $l['id']; ?>">
                <input type="number" name="paginas_lidas" value="<?php echo $l['paginas_lidas']; ?>" required>
                <button type="submit">Atualizar</button>
            </form>
        </td>
        <td><a href="?deletar=<?php echo $l['id']; ?>" onclick="return confirm('Excluir?')">Excluir</a></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>