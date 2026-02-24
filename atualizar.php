<?php
include 'config/conexao.php';

$id = $_POST['id'];
$nome = htmlspecialchars($_POST['nome']);
$email = htmlspecialchars($_POST['email']);
$telefone = htmlspecialchars($_POST['telefone']);

$sql = "UPDATE clientes 
        SET nome = :nome, email = :email, telefone = :telefone
        WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':nome' => $nome,
    ':email' => $email,
    ':telefone' => $telefone,
    ':id' => $id
]);

header("Location: listar.php");
exit;
?>