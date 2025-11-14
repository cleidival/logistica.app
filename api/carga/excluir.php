<?php
include '../repository/conexao.php';

$id = $_GET['id'];


$sql = "DELETE FROM cargas WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

echo json_encode(["status" => "deleted"]);

?>