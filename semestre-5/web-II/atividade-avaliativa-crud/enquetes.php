<?php
require 'conexao.php';

function criarEnquete($conn, $pergunta) {
    $sql = "INSERT INTO enquetes (pergunta) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$pergunta]);
    return $conn->lastInsertId();
}

function adicionarOpcao($conn, $enquete_id, $texto) {
    $sql = "INSERT INTO opcoes (enquete_id, opcao_texto) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$enquete_id, $texto]);
}

function votar($conn, $opcao_id) {
    $sql = "UPDATE opcoes SET votos = votos + 1 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$opcao_id]);
}

function listarEnquetes($conn) {
    $sql = "SELECT * FROM enquetes ORDER BY id DESC";
    return $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function obterOpcoes($conn, $enquete_id) {
    $sql = "SELECT * FROM opcoes WHERE enquete_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$enquete_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function deletarEnquete($conn, $id) {
    $sql = "DELETE FROM enquetes WHERE id = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['criar_enquete'])) {
    $enquete_id = criarEnquete($conn, $_POST['pergunta']);
    foreach ($_POST['opcoes'] as $opcao) {
        if (trim($opcao)) adicionarOpcao($conn, $enquete_id, $opcao);
    }
    header("Location: enquetes.php");
    exit;
}
if (isset($_GET['votar'])) {
    votar($conn, $_GET['votar']);
    header("Location: enquetes.php");
    exit;
}
if (isset($_GET['deletar'])) {
    deletarEnquete($conn, $_GET['deletar']);
    header("Location: enquetes.php");
    exit;
}
$enquetes = listarEnquetes($conn);
?>
<!DOCTYPE html>
<html>
<body>
<h2>Sistema de Enquetes</h2>
<h3>Criar nova enquete</h3>
<form method="POST">
    Pergunta: <input type="text" name="pergunta" required><br>
    Opções (máx 4):<br>
    <input type="text" name="opcoes[]" required> 
    <input type="text" name="opcoes[]" required>
    <input type="text" name="opcoes[]">
    <input type="text" name="opcoes[]"><br>
    <button type="submit" name="criar_enquete">Criar Enquete</button>
</form>
<hr>
<?php foreach($enquetes as $e): 
    $opcoes = obterOpcoes($conn, $e['id']);
    $totalVotos = array_sum(array_column($opcoes, 'votos'));
?>
    <div style="border:1px solid #ccc; margin:10px; padding:10px;">
        <strong><?php echo $e['pergunta']; ?></strong>
        <a href="?deletar=<?php echo $e['id']; ?>" onclick="return confirm('Excluir enquete?')">Excluir</a>
        <ul>
        <?php foreach($opcoes as $o): ?>
            <li><?php echo $o['opcao_texto']; ?> - <?php echo $o['votos']; ?> votos 
                <a href="?votar=<?php echo $o['id']; ?>">Votar</a>
            </li>
        <?php endforeach; ?>
        </ul>
        <?php if($totalVotos > 0): ?>
            <p>Resultados (%): 
            <?php foreach($opcoes as $o): 
                $percent = round(($o['votos']/$totalVotos)*100,1);
                echo "{$o['opcao_texto']}: {$percent}% ";
            endforeach; ?>
            </p>
        <?php endif; ?>
    </div>
<?php endforeach; ?>
</body>
</html>