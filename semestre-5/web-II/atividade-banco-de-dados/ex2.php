<?php
$conn = new mysqli("localhost", "root", "", "escola");
if ($conn->connect_error) {
    echo "Erro na conexão: " . $conn->connect_error;
} else {
    echo "Conectado com sucesso!";
}
$conn->close();
?>
