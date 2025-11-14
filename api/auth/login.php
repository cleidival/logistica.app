<?php
require_once '../functions/functions.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $errors[] = "E-mail e senha são obrigatórios.";
    } else {
        $user = findUserByEmail($email);
        if (!$user || !verifyPassword($password, $user['password'])) {
            $errors[] = "E-mail ou senha inválidos.";
        } elseif (!$user['is_active']) {
            $errors[] = "Conta inativa. <br>Entre em contato com o suporte para verificar.";
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header('Location: ../../index.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-sm">
        <div class="card-body">
          <h4 class="text-center mb-4">Acessar conta</h4>

          <?php if ($errors): ?>
            <div class="alert alert-danger">
              <?php foreach($errors as $e) echo "<div>{$e}</div>"; ?>
            </div>
          <?php endif; ?>

          <form method="post">
            <div class="mb-3">
              <label class="form-label">E-mail</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Senha</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Entrar</button>
          </form>

          <div class="mt-3 text-center">
            <a href="forgot.php">Esqueci a senha</a><br>
            <a href="register.php">Criar uma conta</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
