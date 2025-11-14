<?php
include '../repository/conexao.php';

$_GET['id'] = isset($_GET['id']) ? $_GET['id'] : null;

if ($_GET['id']) {
    $sql = "DELETE FROM vinculos WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $_GET['id']]);
    echo json_encode(["status" => "ok"]);
} else {
    echo json_encode(["status" => "erro", "mensagem" => "ID não fornecido"]);
}


?>