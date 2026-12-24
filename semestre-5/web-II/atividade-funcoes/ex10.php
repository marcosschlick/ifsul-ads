<?php
function calcularIMC($peso, $altura) {
    $imc = $peso / ($altura ** 2);
    if ($imc > 30) {
        echo "Obesidade\n";
    } else if ($imc >= 25) {
        echo "Sobrepeso\n";
    } else if ($imc >= 18.5) {
        echo "Normal\n";
    } else {
        echo "Abaixo do peso\n";
    }
    return $imc;
}

$imc = calcularIMC(50, 1.87);
?>
