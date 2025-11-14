<?php


function getVinculo($id, $pdo) {
    $sql = "SELECT v.id, u.nome AS usuario, d.modelo AS dispositivo, d.serie_aparelho, l.nome_local AS local, v.data_vinculo
            FROM vinculos v
            JOIN usuarios u ON v.usuario_id = u.id
            JOIN dispositivos d ON v.dispositivo_id = d.id
            JOIN locais l ON v.local_id = l.id
            WHERE v.id =:id";
    echo $sql;

    $data["id"] = $id;
    
    $stmt = $pdo->query($sql);
    //$stmt->bindParam(':id', $id);
    $stmt->execute($data);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
