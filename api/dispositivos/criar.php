<?php
include '../repository/conexao.php';
$data = json_decode(file_get_contents("php://input"), true);

try{
        $sql = "INSERT INTO dispositivos (modelo, serie_aparelho, serie_bateria, acessorios, observacoes)
                VALUES (:modelo, :serie_aparelho, :serie_bateria, :acessorios, :observacoes)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);
        echo json_encode(["status" => "ok"]);

}catch(Exception $e){
    echo json_encode(["status" => "erro", "mensagem" => $e->getMessage()]);
    exit;
}
?>
