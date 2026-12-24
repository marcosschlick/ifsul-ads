<?php
function formatarMoeda($valor) {
    return "R$ " . number_format($valor, 2, ',', '.');
}

$valor = 1234.56;
echo formatarMoeda($valor) . "\n";
?>
