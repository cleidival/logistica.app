<?php

include '../repository/conexao.php';

$sql = "SELECT * FROM locais ORDER BY id ASC";
$stmt = $pdo->prepare($sql);
echo json_encode($stmt->execute() ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [] );

?>