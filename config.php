<?php

$host = "localhost";
$usuario = "root";
$senha = "131510li";
$banco = "clientes";

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

?>