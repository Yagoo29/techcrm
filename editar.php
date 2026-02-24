<?php
include 'config/conexao.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID inválido.");
}

$id = (int) $_GET['id'];

$sql = "SELECT * FROM clientes WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$cliente = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cliente) {
    die("Cliente não encontrado.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>TechCRM - Editar Cliente</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>Editar Cliente</h2>

<form action="atualizar.php" method="POST">
    
    <input type="hidden" name="id" value="<?= $cliente['id'] ?>">

    <label>Nome</label>
    <input type="text" name="nome" 
        value="<?= htmlspecialchars($cliente['nome']) ?>" required>

    <label>Email</label>
    <input type="email" name="email" 
        value="<?= htmlspecialchars($cliente['email']) ?>" required>

    <label>Telefone</label>
    <input type="text" name="telefone" 
        value="<?= htmlspecialchars($cliente['telefone']) ?>">

    <button type="submit">Atualizar</button>
</form>

<br>
<div style="text-align:center;">
    <a href="listar.php">Voltar</a>
</div>

</body>
</html>