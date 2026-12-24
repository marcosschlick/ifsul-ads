<?php
require 'conexao.php';

function inserirCurso($conn, $nome, $carga, $nivel) {
    $sql = "INSERT INTO cursos (nome, carga_horaria, nivel) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$nome, $carga, $nivel]);
}

function listarCursos($conn, $filtro_nivel = null) {
    $sql = "SELECT * FROM cursos";
    if ($filtro_nivel) {
        $sql .= " WHERE nivel = '$filtro_nivel'";
    }
    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function buscarCurso($conn, $id) {
    $sql = "SELECT * FROM cursos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function atualizarCurso($conn, $id, $nome, $carga, $nivel) {
    $sql = "UPDATE cursos SET nome=?, carga_horaria=?, nivel=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$nome, $carga, $nivel, $id]);
}

function deletarCurso($conn, $id) {
    $sql = "DELETE FROM cursos WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao'])) {
    if ($_POST['acao'] == 'inserir') {
        inserirCurso($conn, $_POST['nome'], $_POST['carga'], $_POST['nivel']);
        header("Location: cursos.php");
        exit;
    } elseif ($_POST['acao'] == 'atualizar') {
        atualizarCurso($conn, $_POST['id'], $_POST['nome'], $_POST['carga'], $_POST['nivel']);
        header("Location: cursos.php");
        exit;
    }
}
if (isset($_GET['deletar'])) {
    deletarCurso($conn, $_GET['deletar']);
    header("Location: cursos.php");
    exit;
}
$filtro = isset($_GET['nivel']) ? $_GET['nivel'] : null;
$cursos = listarCursos($conn, $filtro);
$editando = isset($_GET['editar']) ? buscarCurso($conn, $_GET['editar']) : null;
?>
<!DOCTYPE html>
<html>
<body>
<h2>Cursos Livres</h2>
<form method="POST">
    <input type="hidden" name="acao" value="<?php echo $editando ? 'atualizar' : 'inserir'; ?>">
    <?php if($editando): ?><input type="hidden" name="id" value="<?php echo $editando['id']; ?>"><?php endif; ?>
    Nome: <input type="text" name="nome" value="<?php echo $editando ? $editando['nome'] : ''; ?>" required><br>
    Carga horária: <input type="number" name="carga" value="<?php echo $editando ? $editando['carga_horaria'] : ''; ?>" required><br>
    Nível: <select name="nivel"><option value="basico">Básico</option><option value="intermediario">Intermediário</option><option value="avancado">Avançado</option></select><br>
    <button type="submit"><?php echo $editando ? 'Atualizar' : 'Cadastrar'; ?></button>
</form>
<hr>
<a href="?">Todos</a> | <a href="?nivel=basico">Básico</a> | <a href="?nivel=intermediario">Intermediário</a> | <a href="?nivel=avancado">Avançado</a>
<table border="1">
    <tr><th>Nome</th><th>Carga Horária</th><th>Nível</th><th>Ações</th></tr>
    <?php foreach($cursos as $c): ?>
    <tr><td><?php echo $c['nome']; ?></td><td><?php echo $c['carga_horaria']; ?>h</td><td><?php echo $c['nivel']; ?></td><td><a href="?editar=<?php echo $c['id']; ?>">Editar</a> <a href="?deletar=<?php echo $c['id']; ?>">Excluir</a></td></tr>
    <?php endforeach; ?>
</table>
</body>
</html>