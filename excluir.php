<?php
include 'config/conexao.php';

$id = $_GET['id'];

$sql = "DELETE FROM clientes WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

header("Location: listar.php");
exit;
?>