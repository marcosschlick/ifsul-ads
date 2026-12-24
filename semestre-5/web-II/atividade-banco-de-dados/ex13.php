<?php
$conn = new PDO("mysql:host=localhost;dbname=escola", "root", "");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
echo "Conectado com PDO!";
?>
