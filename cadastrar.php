<?php
include 'config/conexao.php';

$sql = "INSERT INTO clientes (nome, email, telefone) VALUES (:nome, :email, :telefone)";
$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':nome' => $_POST['nome'],
    ':email' => $_POST['email'],
    ':telefone' => $_POST['telefone']
]);

header("Location: listar.php");
?>