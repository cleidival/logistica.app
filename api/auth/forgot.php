<?php
require_once '../functions/functions.php';
$success = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    if (!$email) $errors[] = "Informe um e-mail válido.";

    if (empty($errors)) {
        $user = findUserByEmail($email);
        if ($user) {
            $token = createResetToken($user['id']);
            sendResetEmail($user['email'], $user['name'], $token);
        }
        $success = "Se o e-mail estiver cadastrado, enviaremos instruções para redefinir sua senha.";
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Esqueci a senha</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-sm">
        <div class="card-body">
          <h4 class="text-center mb-4">Recuperar senha</h4>

          <?php if ($errors): ?><div class="alert alert-danger"><?php foreach($errors as $e) echo "<div>{$e}</div>"; ?></div><?php endif; ?>
          <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

          <form method="post">
            <div class="mb-3">
              <label class="form-label">E-mail cadastrado</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100">Enviar link de redefinição</button>
          </form>

          <div class="mt-3 text-center">
            <a href="login.php">Voltar ao login</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
