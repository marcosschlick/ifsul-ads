<?php
function gerarIDUnico() {
    return uniqid();
}

$id = gerarIDUnico();
echo "ID único: $id\n";
?>
