<?php
function calcularMedia($n1, $n2, $n3) {
    $average = ($n1 + $n2 + $n3) / 3;
    if ($average >= 7) {
        echo "Aprovado\n";
    } else {
        echo "Reprovado\n";
    }
    return $average;
}

$average = calcularMedia(1, 9, 8);
?>
