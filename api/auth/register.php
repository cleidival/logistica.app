<?php
require_once '../functions/functions.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (!$name) $errors[] = "Nome é obrigatório.";
    if (!$email) $errors[] = "E-mail inválido.";
    if (strlen($password) < 6) $errors[] = "Senha deve ter ao menos 6 caracteres.";
    if ($password !== $password2) $errors[] = "Senhas não conferem.";

    if (empty($errors)) {
        if (findUserByEmail($email)) {
            $errors[] = "E-mail já cadastrado.";
        } else {
            if (createUser($name, $email, $password)) {
                $success = "Cadastro realizado com sucesso! Faça login.";
            } else {
                $errors[] = "Erro ao cadastrar. Tente novamente.";
            }
        }
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cadastre-se</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h4 class="text-center mb-4">Criar conta</h4>

          <?php if ($errors): ?>
            <div class="alert alert-danger"><?php foreach($errors as $e) echo "<div>{$e}</div>"; ?></div>
          <?php endif; ?>

          <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
          <?php endif; ?>

          <form method="post">
            <div class="mb-3">
              <label class="form-label">Nome</label>
              <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">E-mail</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Senha</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Confirmar senha</label>
              <input type="password" name="password2" class="form-control" required>
            </div>
            <button class="btn btn-success w-100">Cadastrar</button>
          </form>

          <div class="mt-3 text-center">
            <a href="login.php">Já tem conta? Entrar</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
