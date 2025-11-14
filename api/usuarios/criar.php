<?php
include '../repository/conexao.php';

$data = json_decode(file_get_contents('php://input'), true);

$sql = "INSERT INTO usuarios (nome, cpf, telefone, email) VALUES (:nome, :cpf, :telefone,  :email)";
$stmt = $pdo->prepare($sql);

$stmt->bindParam(':nome', $data['nome']);
$stmt->bindParam(':cpf', $data['cpf']);
$stmt->bindParam(':telefone', $data['telefone']);
$stmt->bindParam(':email', $data['email']);
$stmt->execute();

echo json_encode(['status' => 'created']);
?>
