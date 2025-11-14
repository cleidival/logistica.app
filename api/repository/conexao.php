<?php
$host = "localhost";
$user = "u837536655_logistica";
$pass = "nRZ@95A124";
$dbname = "u837536655_logistica";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Conexão falhou: " . $e->getMessage();
    //exit;
}

?>