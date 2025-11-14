
<div class="container">
    <h3 class="text-center mb-4">Gerenciamento de Usuários</h3>

    <form id="formUsuario" class="row g-3 mb-4">
      <input type="hidden" name="id" value="0">
      <div class="col-md-3"><input name="nome" placeholder="Nome" class="form-control" required></div>
      <div class="col-md-2"><input name="cpf" placeholder="CPF" class="form-control"></div>
      <div class="col-md-2"><input name="telefone" placeholder="Telefone" class="form-control"></div>
      <div class="col-md-3"><input name="email" placeholder="Email" class="form-control"></div>
      <div class="col-md-2 text-end">
        <button class="btn btn-primary w-100">Salvar</button>
      </div>
    </form>

     <div class="row">
      <form id="formFiltrarUsuarios" class="row g-3 mb-4">
        <div class="position-relative">
          <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
          <input name="filtrarUsuario" placeholder="Buscar Usuário" class="form-control ps-5" id="campoUsuarioBusca" onkeyup="filtrarTabela(this, '#tabelaUsuarios')" />
        </div>
        
      </form>
    </div>     


    <div class="row mb-2">
      <div class="col"><h5>Lista de Usuários</h5></div>
      <div class="col text-end">
        <button onclick="table()" class="btn btn-light btn-sm"><i class="bi bi-table"></i></button>  
        <button onclick="card()" class="btn btn-light btn-sm"><i class="bi bi-person-vcard-fill"></i></button>  
        <button onclick="listar()" class="btn btn-light btn-sm"><i class="bi bi-arrow-clockwise"></i> Atualizar</button>  
      </div>
    </div>
    <div class="table-responsive" id="tabelaUsuariosContainer">  
      <table class="table table-bordered text-center" id="tabelaUsuarios">
        <thead class="table-light">
          <tr><th>ID</th><th>Nome</th><th>CPF</th><th>Telefone</th><th>Email</th><th>Ações</th></tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>

    <!-- Cards -->
    <div class="row g-3" id="cards">
      
    </div>

    <!-- Toast -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
      <div id="toastMensagem" class="toast align-items-center text-white bg-success border-0" role="alert">
        <div class="d-flex">
          <div class="toast-body"></div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
      </div>
    </div>

</div>

<script>
  function table() {
    document.querySelector('#tabelaUsuariosContainer').style.display = 'block';
    document.querySelector('#cards').style.display = 'none';
  }
  function card() {
    document.querySelector('#tabelaUsuariosContainer').style.display = 'none';
    document.querySelector('#cards').style.display = 'flex';
  }
  table();
async function listar() {
  const res = await fetch('../api/usuarios/listar.php');
  const usuarios = await res.json();
  const tbody = document.querySelector('#tabelaUsuarios tbody');
  tbody.innerHTML = usuarios.map(u => `
    <tr>
      <td>${u.id}</td>
      <td>${u.nome}</td>
      <td>${u.cpf}</td>
      <td>${u.telefone}</td>
      <td>${u.email}</td>
      <td>
        <button onclick='editar(${JSON.stringify(u)})' class="btn btn-light btn-sm"><i class="bi bi-pencil-square"></i> Editar</button>
        <button onclick="excluir(${u.id})" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Excluir</button>
      </td>
    </tr>`).join('');

  const uCards = document.querySelector('#cards');
  uCards.innerHTML = usuarios.map(u => `
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
      <div class="card h-100 shadow-sm">
        <div class="card-header bg-white">
          <h5 class="card-title"><i class="bi bi-person text-primary"></i> ${u.nome}</h5>
          <div class="btn-group float-end" role="group" aria-label="Ações">
            <button onclick='editar(${JSON.stringify(u)})' class="btn btn-outline-secondary btn-sm "><i class="bi bi-pencil-square"></i>
  </button>
            <button onclick="excluir(${u.id})" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i>
  </button>
          </div>
        </div>
        <div class="card-body">
          <p class="card-text"># CPF: ${u.cpf}</p>
          <p class="card-text"><i class="bi bi-telephone"></i> Telefone: ${u.telefone}</p>
          <p class="card-text"><i class="bi bi-envelope"></i> Email: ${u.email}</p>
          </div>
      </div>
    </div>`).join('');
}

document.querySelector('#formUsuario').addEventListener('submit', async e => {
  e.preventDefault();
  const data = Object.fromEntries(new FormData(e.target).entries());
  console.log(data);
  if(data.id > 0){
    try{
      const response = await fetch('../api/usuarios/atualizar.php', { method: 'POST', body: JSON.stringify(data) });
      const result = await response.json();
      if(response.ok){
        showToast('Usuário atualizado com sucesso.');
      }else{
        showToast(result.message||"Erro ao atualizar usuário", false);
      }
      
    }catch(error){
      showToast(error || 'Erro ao atualizar usuário.', false);
      console.error('Erro ao atualizar usuário:', error);
    }

  }else{
    try{
      const response = await fetch('../api/usuarios/criar.php', { method: 'POST', body: JSON.stringify(data) });
      const result = await response.json();
      if(response.ok){
        showToast(result.message || 'Usuário criado com sucesso.');
      }else{
        showToast(result.message || 'Erro ao criar usuário.', false);
      }
    }catch(error){
      showToast(error || 'Erro ao criar usuário.', false);
      console.error('Erro ao criar usuário:', error);
    }
  }

    
  
  
  e.target.reset();
  listar();
});

async function excluir(id) {
  await fetch(`../api/usuarios/excluir.php?id=${id}`);
  listar();
}

 function editar(usuario) {
 // const res = await fetch(`../api/usuarios/obter.php?id=${id}`);
  //const usuario = await res.json();
  console.log(usuario);
  const form = document.querySelector('#formUsuario');
  form.id.value = usuario.id;
  form.nome.value = usuario.nome;
  form.cpf.value = usuario.cpf;
  form.telefone.value = usuario.telefone;
  form.email.value = usuario.email;
}

listar();




</script>

