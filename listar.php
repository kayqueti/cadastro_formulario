<?php
include("config.php");

$sql = "SELECT * FROM clientes ORDER BY id DESC";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Clientes cadastrados</title>

<style>

body{
font-family: Arial;
background:#f4f6f9;
padding:40px;
}

.container{
max-width:900px;
margin:auto;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

h2{
text-align:center;
margin-bottom:20px;
color:#2c5364;
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#2c5364;
color:white;
padding:12px;
text-align:left;
}

td{
padding:12px;
border-bottom:1px solid #ddd;
}

tr:hover{
background:#f1f1f1;
}

.botao{
display:inline-block;
margin-top:20px;
padding:10px 15px;
background:#2c5364;
color:white;
text-decoration:none;
border-radius:6px;
transition:0.3s;
}

.botao:hover{
background:#203a43;
}

.vazio{
text-align:center;
color:#777;
margin-top:20px;
}

</style>

</head>

<body>

<div class="container">

<h2>Clientes cadastrados</h2>

<?php
if($resultado->num_rows > 0){
?>

<table>

<tr>
<th>ID</th>
<th>Nome</th>
<th>Email</th>
<th>Telefone</th>
<th>Data</th>
</tr>

<?php
while($linha = $resultado->fetch_assoc()){
?>

<tr>

<td><?php echo $linha["id"]; ?></td>
<td><?php echo $linha["nome"]; ?></td>
<td><?php echo $linha["email"]; ?></td>
<td><?php echo $linha["telefone"]; ?></td>
<td><?php echo $linha["created_at"]; ?></td>

</tr>

<?php
}
?>

</table>

<?php
}else{
echo "<p class='vazio'>Nenhum cliente cadastrado ainda</p>";
}
?>

<a class="botao" href="index.php">
Voltar para cadastro
</a>

</div>

</body>
</html>