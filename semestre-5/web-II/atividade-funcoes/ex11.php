<?php
function calculadora($a, $b, $operacao) {
    if ($operacao == "+") {
        $result = $a + $b . "\n";
    } else if ($operacao == "-") {
        $result = $a - $b . "\n";
    } else if ($operacao == "*") {
        $result = $a * $b . "\n";
    } else if ($operacao == "/") {
        $result = $a / $b . "\n";
    } else {
        $result = "Operação inválida\n";
    }
    return $result;
}

$result = calculadora(50, 10, "-");
?>
