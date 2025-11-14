<?php
// functions.php
include '../repository/conexao.php';

session_start();

function sanitize($v) {
    return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8');
}

function findUserByEmail($email) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch();
}

function createUser($name, $email, $password) {
    global $pdo;
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    return $stmt->execute([$name, $email, $hash]);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function createResetToken($userId) {
    global $pdo;
    $token = bin2hex(random_bytes(32));
    $expires = (new DateTime('+1 hour'))->format('Y-m-d H:i:s');
    $stmt = $pdo->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?");
    $stmt->execute([$token, $expires, $userId]);
    return $token;
}

function findUserByToken($token) {
    global $pdo;
    $now = (new DateTime())->format('Y-m-d H:i:s');
    $stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token = ? AND reset_expires > ?");
    $stmt->execute([$token, $now]);
    return $stmt->fetch();
}

function clearResetToken($userId) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE users SET reset_token = NULL, reset_expires = NULL WHERE id = ?");
    $stmt->execute([$userId]);
}

// Envio de email: ajustar com PHPMailer ou mail()
// Exemplo simples usando mail() - em produção prefira PHPMailer e SMTP autent.
function sendResetEmail($toEmail, $toName, $token) {
    $resetUrl = sprintf(
        "%s/reset.php?token=%s",
        // ajuste a base do site:
        (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://{$_SERVER['HTTP_HOST']}" . dirname($_SERVER['REQUEST_URI']),
        $token
    );
    $subject = "Redefinir senha";
    $message = "Olá {$toName},\n\n";
    $message .= "Recebemos um pedido para redefinir sua senha. Clique no link abaixo para criar uma nova senha (válido por 1 hora):\n\n";
    $message .= $resetUrl . "\n\n";
    $message .= "Se você não solicitou, ignore este e-mail.\n\nAtenciosamente,\nEquipe";
    $headers = "From: no-reply@agronorteconstrucao.com.br\r\n";
    // IMPORTANTE: mail() pode não funcionar em ambientes locais sem configuração SMTP.
    return mail($toEmail, $subject, $message, $headers);
}
