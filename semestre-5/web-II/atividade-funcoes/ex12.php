<?php
function texto($texto) {
    $maiusculo = strtoupper($texto);
    $caracteres = strlen($texto);
    echo "Número de caracteres: $caracteres\n";
    return $maiusculo;
}

$resultado = texto("Olá mundo");
echo "Texto em maiúsculo: $resultado\n";
?>
