<?php

include '../repository/conexao.php';

$id = $_GET['id'] ?? null;
if ($id) {
    $sql = "DELETE FROM dispositivos WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    echo json_encode(["status" => "deleted"]);
}

?>