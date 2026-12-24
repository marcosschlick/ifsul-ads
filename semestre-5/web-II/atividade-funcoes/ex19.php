<?php
function formatarData($data) {
    $timestamp = strtotime($data);
    if ($timestamp === false) {
        return "Data inválida";
    }
    return date("d/m/Y", $timestamp);
}

$data = "2025-03-15";
echo formatarData($data) . "\n";
?>
