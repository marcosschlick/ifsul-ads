<?php
function verificarLogin($usuario, $senha) {
    $usuarioCorreto = "admin";
    $senhaCorreta = "1234";
    if ($usuario === $usuarioCorreto && $senha === $senhaCorreta) {
        return "Login válido";
    } else {
        return "Login inválido";
    }
}

echo verificarLogin("admin", "1234") . "\n";
echo verificarLogin("user", "wrong") . "\n";
?>
