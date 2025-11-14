<?php
include '../repository/conexao.php';

    $sql = "SELECT * FROM dispositivos WHERE id not in(select dispositivo_id from vinculos)";

    $stmt = $pdo->prepare($sql);
    echo json_encode($stmt->execute() ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [] );

?>
