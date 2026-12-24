<?php
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    echo "Requisição GET";
} else if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "Requisição POST";
}
?>
