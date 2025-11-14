<?php
include '../repository/conexao.php';

$data = json_decode(file_get_contents("php://input"), true);
$sql = "INSERT INTO locais (nome_local, endereco) VALUES (:nome_local, :endereco)";
$stmt = $pdo->prepare($sql);
$stmt->execute($data);
echo json_encode(["status" => "ok"]);
?>
