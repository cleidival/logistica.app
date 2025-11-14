<?php
include 'api/repository/conexao.php';
$dataHoje = date('Y-m-d');

$stmt = $pdo->prepare("SELECT * FROM cargas WHERE data_carga = ?");
$stmt->execute([$dataHoje]);
$cargas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalCargas = array_sum(array_column($cargas, 'concluida'));
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Relatório de Cargas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
<section class="mx-auto text-center mb-4">
  <img src="https://gestao.agronorteconstrucao.com.br/wp-content/uploads/2025/07/cropped-4.png" width="100px" />
</section>
<h4 class="text-center fw-bold text-decoration-underline">RELATÓRIO</h4>
<p class="text-center">CARGAS DO DIA <?= date('d/m/Y') ?></p>


<table class="table table-bordered text-center">
  <thead class="table-light">
    <tr>
      <th>TAREFA</th>
      <th>AGUARDANDO</th>
      <th>INICIADA</th>
      <th>CONCLUÍDA</th>
      <th>TOTAL</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($cargas as $c): if ($c['tarefa'] !== 'CAMINHAO'): ?>
    <tr>
      <td><?= $c['tarefa'] ?></td>
      <td><?= $c['aguardando'] ?></td>
      <td><?= $c['iniciada'] ?></td>
      <td><?= $c['concluida'] ?></td>
      <td><?= ($c['aguardando']+$c['iniciada']+$c['concluida']) ?></td>
    </tr>
    <?php endif; endforeach; ?>
  </tbody>
</table>

<h5 class="text-center fw-bold mt-5">CARGAS P/ CAMINHÃO</h5>
<table class="table table-bordered text-center">
  <thead class="table-light">
    <tr>
      <th>TAREFA</th>
      <th>FALTA SEPARAR E CONFERIR</th>
      <th>AGUARDANDO CAMINHÃO</th>
      <th>EM ROTA</th>
      <th>TOTAL</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($cargas as $c): if ($c['tarefa'] === 'CAMINHAO'): ?>
    <tr>
      <td><?= $c['tarefa'] ?></td>
      <td><?= $c['aguardando'] ?></td>
      <td><?= $c['iniciada'] ?></td>
      <td><?= $c['concluida'] ?></td>
      <td><?= ($c['aguardando']+$c['iniciada']+$c['concluida']) ?></td>
    </tr>
    <?php endif; endforeach; ?>
  </tbody>
</table>
</body>
</html>
