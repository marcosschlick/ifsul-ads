<?php
// No arquivo excluir.php
if (isset($_GET['id']) && isset($_GET['confirm']) && $_GET['confirm'] == 'yes') {
    $id = $_GET['id'];
    $conn = new mysqli("localhost", "root", "", "escola");
    $conn->query("DELETE FROM alunos WHERE id=$id");
    header("Location: listar.php");
    exit;
} elseif (isset($_GET['id'])) {
    $id = $_GET['id'];
    echo "<script>
        if (confirm('Tem certeza que deseja excluir o aluno ID $id?')) {
            window.location.href = 'excluir.php?id=$id&confirm=yes';
        } else {
            window.location.href = 'listar.php';
        }
    </script>";
} else {
    header("Location: listar.php");
}
?>
