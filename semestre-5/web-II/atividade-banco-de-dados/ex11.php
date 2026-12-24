<?php
$conn = new mysqli("localhost", "root", "", "escola");
$result = $conn->query("SELECT * FROM alunos");

echo "<table border='1'>
<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Idade</th>
    <th>Ações</th>
</tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['nome']}</td>
        <td>{$row['idade']}</td>
        <td>
            <a href='editar.php?id={$row['id']}'>Editar</a> |
            <a href='excluir.php?id={$row['id']}' onclick='return confirm(\"Tem certeza?\")'>Excluir</a>
        </td>
    </tr>";
}

echo "</table>";
$conn->close();
?>
