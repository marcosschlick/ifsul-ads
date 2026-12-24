<?php
$usuarios = [];

function cadastrarUsuario($nome, $idade) {
    global $usuarios;
    $usuarios[] = ['nome' => $nome, 'idade' => $idade];
}

function listarUsuarios() {
    global $usuarios;
    if (empty($usuarios)) {
        echo "Nenhum usuário cadastrado.\n";
        return;
    }
    foreach ($usuarios as $usuario) {
        echo "Nome: {$usuario['nome']}, Idade: {$usuario['idade']}\n";
    }
}

function calcularMediaIdade() {
    global $usuarios;
    if (empty($usuarios)) {
        return 0;
    }
    $total = 0;
    foreach ($usuarios as $usuario) {
        $total += $usuario['idade'];
    }
    return $total / count($usuarios);
}

cadastrarUsuario("João", 25);
cadastrarUsuario("Maria", 30);
cadastrarUsuario("Pedro", 22);

echo "Lista de usuários:\n";
listarUsuarios();

$media = calcularMediaIdade();
echo "Total de usuários: " . count($usuarios) . "\n";
echo "Média de idade: " . number_format($media, 2) . "\n";
?>
