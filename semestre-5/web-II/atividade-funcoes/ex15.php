<?php
function calcularDesconto($preco, $percentual) {
    $desconto = $preco * ($percentual / 100);
    return $preco - $desconto;
}

$preco = 100;
$percentual = 10;
$precoComDesconto = calcularDesconto($preco, $percentual);
echo "Preço com desconto: R$ " . number_format($precoComDesconto, 2, ',', '.') . "\n";
?>
