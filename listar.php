<?php
include 'config/conexao.php';

$stmt = $pdo->query("SELECT * FROM clientes ORDER BY id DESC");
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>TechCRM - Lista de Clientes</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>Lista de Clientes</h2>

<table>
<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Email</th>
    <th>Telefone</th>
    <th>Ações</th>
</tr>

<?php foreach($clientes as $cliente): ?>
<tr>
    <td><?= $cliente['id'] ?></td>
    <td><?= htmlspecialchars($cliente['nome']) ?></td>
    <td><?= htmlspecialchars($cliente['email']) ?></td>
    <td><?= htmlspecialchars($cliente['telefone']) ?></td>
    <td>
        <a href="editar.php?id=<?= $cliente['id'] ?>">Editar</a> |
        <a href="excluir.php?id=<?= $cliente['id'] ?>" 
           onclick="return confirm('Tem certeza que deseja excluir?')">
           Excluir
        </a>
    </td>
</tr>
<?php endforeach; ?>

</table>

<br>
<div style="text-align:center;">
    <a href="index.php">Voltar</a>
</div>

</body>
</html>