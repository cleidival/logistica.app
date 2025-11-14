
  <div class="container">
    <h3 class="text-center mb-4">Gerenciamento de Locais</h3>

    <form id="formLocal" class="row g-3 mb-4">
      <div class="col-md-3"><input name="nome_local" placeholder="Nome Local" class="form-control" required></div>
      <div class="col-md-3"><input name="endereco" placeholder="Endereço" class="form-control"></div>
      <div class="col-md-2 text-end">
        <button class="btn btn-primary w-100">Salvar</button>
      </div>
    </form>

    <table class="table table-bordered text-center" id="tabelaLocais">
      <thead class="table-light">
        <tr><th>ID</th><th>Nome Local</th><th>Endereço</th><th>Ações</th></tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>

<script>
async function listar() {
  const res = await fetch('../api/locais/listar.php');
  const locais = await res.json();
  const tbody = document.querySelector('#tabelaLocais tbody');
  tbody.innerHTML = locais.map(l => `
    <tr>
      <td>${l.id}</td><td>${l.nome_local}</td><td>${l.endereco}</td>
      
      <td><button onclick="excluir(${l.id})" class="btn btn-danger btn-sm">Excluir</button></td>
    </tr>`).join('');
}

document.querySelector('#formLocal').addEventListener('submit', async e => {
  e.preventDefault();
  const data = Object.fromEntries(new FormData(e.target).entries());
  await fetch('../api/locais/criar.php', { method: 'POST', body: JSON.stringify(data) });
  e.target.reset();
  listar();
});

async function excluir(id) {
  await fetch(`../api/locais/excluir.php?id=${id}`);
  listar();
}

listar();
</script>
