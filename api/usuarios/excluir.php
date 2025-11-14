<?php
include '../repository/conexao.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
echo json_encode(["status" => "deleted"]);
?>
