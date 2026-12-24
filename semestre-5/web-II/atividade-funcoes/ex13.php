<?php
function maiorValor($array) {
    return max($array);
}

$numeros = [5, 12, 8, 23, 1];
$maior = maiorValor($numeros);
echo "Maior valor: $maior\n";
?>
