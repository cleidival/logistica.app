<?php
require_once '../functions/functions.php';
$token = $_GET['token'] ?? null;
$errors = [];
$success = '';

if (!$token) die('Token ausente.');

$user = findUserByToken($token);
if (!$user) die('Token inválido ou expirado.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (strlen($password) < 6) $errors[] = "Senha precisa ter ao menos 6 caracteres.";
    if ($password !== $password2) $errors[] = "Senhas não conferem.";

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?");
        if ($stmt->execute([$hash, $user['id']])) {
            $success = "Senha redefinida com sucesso! Você pode fazer login.";
            header("refresh:2;url=login.php");
        } else {
            $errors[] = "Erro ao redefinir senha.";
        }
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Redefinir senha</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-sm">
        <div class="card-body">
          <h4 class="text-center mb-4">Nova senha</h4>

          <?php if ($errors): ?><div class="alert alert-danger"><?php foreach($errors as $e) echo "<div>{$e}</div>"; ?></div><?php endif; ?>
          <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

          <form method="post">
            <div class="mb-3">
              <label class="form-label">Nova senha</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Confirmar senha</label>
              <input type="password" name="password2" class="form-control" required>
            </div>
            <button class="btn btn-success w-100">Salvar nova senha</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
