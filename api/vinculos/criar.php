<?php
include '../repository/conexao.php';

$data = json_decode(file_get_contents("php://input"), true);
//echo var_dump($data);
try{
        //$pdo->beginTransaction();
        $sql = "INSERT INTO vinculos (usuario_id, dispositivo_id, local_id, data_vinculo)
        VALUES (:usuario_id, :dispositivo_id, :local_id, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);
        echo json_encode(["status" => "ok"]);
} catch(Exception $e){
        echo json_encode(["status" => "erro", "mensagem" => $e->getMessage()]);
        exit;   
}
?>
