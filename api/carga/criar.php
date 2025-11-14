<?php
include '../repository/conexao.php';

//interface to send JSON data
$data = json_decode(file_get_contents('php://input'), true);


$sql = "INSERT INTO cargas(data_carga, tarefa, aguardando, iniciada, concluida)
VALUES (:data_carga, :tarefa, :aguardando, :iniciada, :concluida)";


$stmt = $pdo->prepare($sql);
$stmt->execute($data);

echo json_encode(["status" => "ok"]);

?>