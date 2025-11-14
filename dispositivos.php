
  <div class="container">
    <h3 class="text-center mb-4">Gerenciamento de Dispositivos</h3>

    <form id="formDispositivos" class="row g-3 mb-4">
      <div class="col-md-4"><input name="modelo" placeholder="Modelo Dispositivo" class="form-control" required></div>
      <div class="col-md-4"><input name="serie_aparelho" placeholder="Serie Dispositivo" class="form-control"></div>
      <div class="col-md-4"><input name="serie_bateria" placeholder="Serie Bateria" class="form-control"></div>
      <div class="col-md-4"><input name="acessorios" placeholder="Acessorios" class="form-control"></div>
      <div class="col-md-6"><input name="observacoes" placeholder="Observacoes" class="form-control"></div>
      <div class="col-md-2 text-end">
        <button class="btn btn-primary w-100">Salvar</button>
      </div>
    </form>

    <table class="table table-bordered text-center" id="tabelaDispositivos">
      <thead class="table-light">
        <tr><th>ID</th><th>Modelo</th><th>Serie Dispositivo</th><th>Serie Bateria</th><th>Acessorios</th><th>Observacoes</th><th>Ações</th></tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>

<script>
async function listar() {
  const res = await fetch('../api/dispositivos/listar.php');
  const dispositivos = await res.json();
  const tbody = document.querySelector('#tabelaDispositivos tbody');
  tbody.innerHTML = dispositivos.map(d => `
    <tr>
      <td>${d.id}</td><td>${d.modelo}</td><td>${d.serie_aparelho}</td>
      <td>${d.serie_bateria}</td><td>${d.acessorios}</td><td>${d.observacoes}</td>
      <td><button onclick="excluir(${d.id})" class="btn btn-danger btn-sm">Excluir</button></td>
    </tr>`).join('');
}

document.querySelector('#formDispositivos').addEventListener('submit', async e => {
  e.preventDefault();
  const data = Object.fromEntries(new FormData(e.target).entries());
  await fetch('../api/dispositivos/criar.php', { method: 'POST', body: JSON.stringify(data) });
  e.target.reset();
  listar();
});

async function excluir(id) {
  await fetch(`../api/dispositivos/excluir.php?id=${id}`);
  listar();
}

listar();
</script>

 