<?php
include '../repository/conexao.php';

$data = json_decode(file_get_contents('php://input'));
$id = $data['id'];
unset($data['id']);

$cols = [];
foreach($data as $key=>$val){
    $cols[] = "$key = :$key";
}

$sql = "UPDATE cargas SET ".implode(",", $cols)." WHERE id=:id";
$stmt = $pdo->prepare($sql);
$data['id'] = $id;
$stmt->execute($data);

echo json_encode(["status"=>"ok"]);

?>
