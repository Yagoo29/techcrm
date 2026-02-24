<?php include 'config/conexao.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>TechCRM</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>Cadastro de Cliente</h2>

<form action="cadastrar.php" method="POST">
  <input type="text" name="nome" placeholder="Nome" required>
  <input type="email" name="email" placeholder="Email" required>
  <input type="text" name="telefone" placeholder="Telefone">
  <button type="submit">Cadastrar</button>
</form>

<br>
<div style="text-align:center;">
  <a href="listar.php">Ver Clientes</a>
</div>

</body>
</html>