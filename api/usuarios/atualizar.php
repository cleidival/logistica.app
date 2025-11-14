<?php
include '../repository/conexao.php';

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'];
unset($data['id']);
$cols = [];
try{
    $pdo->beginTransaction();
    foreach ($data as $k => $v) $cols[] = "$k = :$k";
    $sql = "UPDATE usuarios SET ".implode(",", $cols)." WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $data['id'] = $id;
    $stmt->execute($data);
    if(PDO::ERR_NONE !== $stmt->errorCode()){
        throw new Exception(implode(" | ", $stmt->errorInfo()));
    }
    $pdo->commit();
    echo json_encode(["status" => "updated"]);

} catch(Exception $e){
    echo json_encode(["status" => "erro", "mensagem" => $e->getMessage()]);
    exit;   
}


?>
