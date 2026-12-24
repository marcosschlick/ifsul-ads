<?php
function validarSenha($senha) {
    if (strlen($senha) >= 8 && preg_match('/[0-9]/', $senha)) {
        return "Senha válida";
    } else {
        return "Senha inválida";
    }
}

$senha1 = "abc12345";
$senha2 = "abcde";
echo validarSenha($senha1) . "\n";
echo validarSenha($senha2) . "\n";
?>
