<?php
include '../repository/conexao.php';

$stmt = $pdo->query("SELECT * FROM cargas ORDER BY data_carga DESC");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

?>