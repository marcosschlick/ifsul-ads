<?php
require 'conexao.php';

function inserirTreino($conn, $exercicio, $series, $repeticoes, $carga) {
    $sql = "INSERT INTO treinos (exercicio, series, repeticoes, carga) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$exercicio, $series, $repeticoes, $carga]);
}

function listarTreinos($conn) {
    $sql = "SELECT * FROM treinos";
    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function buscarTreino($conn, $id) {
    $sql = "SELECT * FROM treinos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function atualizarTreino($conn, $id, $exercicio, $series, $repeticoes, $carga) {
    $sql = "UPDATE treinos SET exercicio=?, series=?, repeticoes=?, carga=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$exercicio, $series, $repeticoes, $carga, $id]);
}

function deletarTreino($conn, $id) {
    $sql = "DELETE FROM treinos WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

function volumeTotal($conn) {
    $sql = "SELECT SUM(series * repeticoes * carga) as volume FROM treinos";
    $stmt = $conn->query($sql);
    return $stmt->fetch(PDO::FETCH_ASSOC)['volume'] ?? 0;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] == 'inserir') {
        inserirTreino($conn, $_POST['exercicio'], $_POST['series'], $_POST['repeticoes'], $_POST['carga']);
        header("Location: treinos.php");
        exit;
    } elseif ($_POST['acao'] == 'atualizar') {
        atualizarTreino($conn, $_POST['id'], $_POST['exercicio'], $_POST['series'], $_POST['repeticoes'], $_POST['carga']);
        header("Location: treinos.php");
        exit;
    }
}
if (isset($_GET['deletar'])) {
    deletarTreino($conn, $_GET['deletar']);
    header("Location: treinos.php");
    exit;
}
$treinos = listarTreinos($conn);
$editando = isset($_GET['editar']) ? buscarTreino($conn, $_GET['editar']) : null;
?>
<!DOCTYPE html>
<html>
<body>
<h2>Registro de Treinos</h2>
<form method="POST">
    <input type="hidden" name="acao" value="<?php echo $editando ? 'atualizar' : 'inserir'; ?>">
    <?php if($editando): ?><input type="hidden" name="id" value="<?php echo $editando['id']; ?>"><?php endif; ?>
    Exercício: <input type="text" name="exercicio" value="<?php echo $editando ? $editando['exercicio'] : ''; ?>" required><br>
    Séries: <input type="number" name="series" value="<?php echo $editando ? $editando['series'] : ''; ?>" required><br>
    Repetições: <input type="number" name="repeticoes" value="<?php echo $editando ? $editando['repeticoes'] : ''; ?>" required><br>
    Carga: <input type="number" step="0.5" name="carga" value="<?php echo $editando ? $editando['carga'] : ''; ?>" required><br>
    <button type="submit"><?php echo $editando ? 'Atualizar' : 'Cadastrar'; ?></button>
</form>
<hr>
<table border="1">
    <tr><th>Exercício</th><th>Séries</th><th>Repetições</th><th>Carga</th><th>Volume</th><th>Ações</th></tr>
    <?php foreach($treinos as $t): 
        $vol = $t['series'] * $t['repeticoes'] * $t['carga'];
    ?>
    <tr>
        <td><?php echo $t['exercicio']; ?></td>
        <td><?php echo $t['series']; ?></td>
        <td><?php echo $t['repeticoes']; ?></td>
        <td><?php echo $t['carga']; ?></td>
        <td><?php echo $vol; ?></td>
        <td><a href="?editar=<?php echo $t['id']; ?>">Editar</a> <a href="?deletar=<?php echo $t['id']; ?>">Excluir</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<p><strong>Volume total do treino: <?php echo volumeTotal($conn); ?></strong></p>
</body>
</html>