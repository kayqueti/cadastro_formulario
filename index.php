<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro de Clientes</title>

<style>

body{
font-family: Arial, Helvetica, sans-serif;
background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
margin:0;
}

.container{
background:white;
padding:30px;
width:380px;
border-radius:10px;
box-shadow:0 10px 25px rgba(0,0,0,0.3);
animation: subir 0.4s ease;
}

@keyframes subir{
from{
transform: translateY(20px);
opacity:0;
}
to{
transform: translateY(0);
opacity:1;
}
}

h2{
text-align:center;
margin-bottom:20px;
color:#2c5364;
}

label{
font-weight:bold;
font-size:14px;
}

input{
width:100%;
padding:12px;
margin-top:5px;
margin-bottom:15px;
border-radius:6px;
border:1px solid #ccc;
transition:0.2s;
}

input:focus{
border:1px solid #2c5364;
outline:none;
box-shadow:0 0 5px rgba(44,83,100,0.4);
}

button{
width:100%;
padding:12px;
border:none;
border-radius:6px;
background:#2c5364;
color:white;
font-size:16px;
cursor:pointer;
transition:0.3s;
}

button:hover{
background:#203a43;
}

.link{
text-align:center;
margin-top:15px;
}

.link a{
text-decoration:none;
color:#2c5364;
font-weight:bold;
}

.link a:hover{
text-decoration:underline;
}

</style>

</head>

<body>

<div class="container">

<h2>Cadastro de Clientes</h2>

<form action="salvar.php" method="POST">

<label>Nome</label>
<input type="text" name="nome" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Telefone</label>
<input type="text" name="telefone" required>

<button type="submit">
Cadastrar Cliente
</button>

</form>

<div class="link">
<a href="listar.php">
Ver clientes cadastrados
</a>
</div>

</div>

</body>
</html>