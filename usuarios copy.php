
  <div class="container">
    <h3 class="text-center mb-4">Gerenciamento de Usuários</h3>

    <form id="formUsuario" class="row g-3 mb-4">
      <div class="col-md-3"><input name="nome" placeholder="Nome" class="form-control" required></div>
      <div class="col-md-2"><input name="cpf" placeholder="CPF" class="form-control"></div>
      <div class="col-md-2"><input name="telefone" placeholder="Telefone" class="form-control"></div>
      <div class="col-md-3"><input name="email" placeholder="Email" class="form-control"></div>
      <div class="col-md-2 text-end">
        <button class="btn btn-primary w-100">Salvar</button>
      </div>
    </form>

    <table class="table table-bordered text-center" id="tabelaUsuarios">
      <thead class="table-light">
        <tr><th>ID</th><th>Nome</th><th>CPF</th><th>Telefone</th><th>Email</th><th>Ações</th></tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>

<script>
async function listar() {
  const res = await fetch('../api/usuarios/listar.php');
  const usuarios = await res.json();
  const tbody = document.querySelector('#tabelaUsuarios tbody');
  tbody.innerHTML = usuarios.map(u => `
    <tr>
      <td>${u.id}</td><td>${u.nome}</td><td>${u.cpf}</td>
      <td>${u.telefone}</td><td>${u.email}</td>
      <td><button onclick="excluir(${u.id})" class="btn btn-danger btn-sm">Excluir</button></td>
    </tr>`).join('');
}

document.querySelector('#formUsuario').addEventListener('submit', async e => {
  e.preventDefault();
  const data = Object.fromEntries(new FormData(e.target).entries());
  await fetch('../api/usuarios/criar.php', { method: 'POST', body: JSON.stringify(data) });
  e.target.reset();
  listar();
});

async function excluir(id) {
  await fetch(`../api/usuarios/excluir.php?id=${id}`);
  listar();
}

listar();
</script>

