<?php

include("config.php");

$nome = $_POST["nome"];
$email = $_POST["email"];
$telefone = $_POST["telefone"];

$sql = "INSERT INTO clientes (nome,email,telefone)
VALUES ('$nome','$email','$telefone')";

if ($conn->query($sql) === TRUE){

echo "Cadastro realizado com sucesso!";

echo "<br><br>";

echo "<a href='index.php'>Voltar</a>";

}else{

echo "Erro: " . $conn->error;

}

?>