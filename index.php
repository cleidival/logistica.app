<?php

session_start();

if($_SESSION['user_id'] == null){
    header('Location: api/auth/login.php');
    exit;
}


?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Controle de Cargas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

  </head>
<body class="p-4 bg-light">

   
<?php
include 'topo.php';
 
// index.php

// Captura a rota vinda do .htaccess
$path = isset($_GET['path']) ? trim($_GET['path'], '/') : '';

// Divide por barras
$segments = explode('/', $path);

// Exemplo: /usuarios/1 → ['usuarios', '1']
$pagina = $segments[0] ?? '';
$param  = $segments[1] ?? null;

// Roteamento simples
switch ($pagina) {
    case 'usuarios':
        // Inclui o arquivo de lógica
        include 'usuarios.php';
        break;
    
    case 'dispositivos':
        // Inclui o arquivo de lógica
        include 'dispositivos.php';
        break;    
    
    case 'dispositivos':
        // Inclui o arquivo de lógica
        include 'dispositivos.php';
        break;
    
    case 'locais':
        // Inclui o arquivo de lógica
        include 'locais.php';
        break;

    case 'vinculos':
        // Inclui o arquivo de lógica
        include 'vinculos.php';
        break;
    
    case 'relatorio-cargas':
        // Inclui o arquivo de lógica
        include 'relatorio-cargas.php';
        break;

    case '':
        // Página inicial
        echo "<h1>Bem-vindo ao site Agronorte Construção!</h1>";
        break;

    default:
        // Página não encontrada
        http_response_code(404);
        echo "<h1>Página não encontrada</h1>";
        break;
}
?>




  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <script src="js/global.js"></script>
</body>
</html>
