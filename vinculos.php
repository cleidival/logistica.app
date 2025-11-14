
  <div class="container">
    <div class="row">
      <h3 class="text-center mb-4">Vínculos Usuário-Dispositivo</h3> 
      <p>Gerencie os vínculos entre usuários, dispositivos e locais.</p>
      <div class="col-md-2 text-end">
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalVinculos">+ Novo Vínculo</button>
      </div>
    </div>
    <div class="row">
      <form id="formFiltrarVinculos" class="row g-3 mb-4">
        <div class="position-relative">
          <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
          <input name="filtrarVinculo" placeholder="Buscar Vínvulos" class="form-control ps-5" id="campoVinculoBusca" />
        </div>
        
      </form>
    </div>    
    

   

    <!-- Modal TERMO -->
    <div class="modal fade" id="modalTermo" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="staticBackdropLabel">Termo de Responsabilidade</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <iframe src="https://logistica.agronorteconstrucao.com.br/termo.php?id=23" id="iFrameTermo" width="100%" height="98%"></iframe>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            <button type="button" onclick="Imprimir()" class="btn btn-primary">Imprimir</button>
          </div>
        </div>
      </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="modalVinculos" tabindex="-1" aria-labelledby="modalVinculosLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="modalVinculosLabel">Novo Vínculo</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>   
            <div class="modal-body">
              <form id="formVinculos" class="row g-3 mb-4">
                <div class="col-md-12">
                  <label for="inputSelectUsuario" class="form-label">Usuário</label>
                  <select class="form-select" id="inputSelectUsuario" name="usuario_id">
                    <option selected>Choose...</option>
                  </select>
                </div>
                <div class="col-md-12">
                  <label for="inputSelectDispositivo" class="form-label">Dispositivo</label>
                  <select class="form-select" id="inputSelectDispositivo" name="dispositivo_id">
                    <option selected>Choose...</option>
                  </select>
                </div>
                <div class="col-md-12">
                  <label for="inputSelectLocal" class="form-label">Local</label>
                  <select class="form-select" id="inputSelectLocal" name="local_id">
                    <option selected>Choose...</option>
                  </select>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
              <button type="button" class="btn btn-primary" id="btnCriarVinculo">Criar Vínculo</button>
            </div>
        </div>
      </div>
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
    

    <table class="table table-bordered text-center" id="tabelaVinculos">
      <thead class="table-light">
        <tr><th>ID</th><th>Usuário</th><th>Dispositivo</th><th>Local</th><th>Data Vínculo</th><th>Ações</th></tr>
      </thead>
      <tbody></tbody>
    </table>

  </div>

<script>
async function carregarSelects() {
  const resVinculos = await fetch('../api/vinculos/listar.php');
  const vinculos = await resVinculos.json();
  
  const resDispositivos = await fetch('../api/dispositivos/listarSemVinculo.php');
  const dispositivos = await resDispositivos.json();
  const selectDispositivo = document.getElementById('inputSelectDispositivo');
  selectDispositivo.innerHTML = '<option value="">Selecione...</option>' + 
          dispositivos.map(d => `<option value="${d.id}">${d.modelo}  - S/N: ${d.serie_aparelho} </option>`).join('');

  const resUsuarios = await fetch('../api/usuarios/listar.php');
  const usuarios = await resUsuarios.json();
  const selectUsuario = document.getElementById('inputSelectUsuario');
  selectUsuario.innerHTML = '<option value="">Selecione...</option>' + 
          usuarios.map(u => `<option value="${u.id}">${u.nome}  - ${u.telefone}</option>`).join('');

  const resLocais = await fetch('../api/locais/listar.php');
  const locais = await resLocais.json();
  const selectLocal = document.getElementById('inputSelectLocal');
  selectLocal.innerHTML = '<option value="">Selecione...</option>' + 
          locais.map(l => `<option value="${l.id}">${l.nome_local}</option>`).join('');
}
carregarSelects();

async function listar() {
  const res = await fetch('../api/vinculos/listar.php');
  const vinculos = await res.json();
  const tbody = document.querySelector('#tabelaVinculos tbody');
  tbody.innerHTML = vinculos.map(v => `
    <tr>
      <td>${v.id}</td><td>${v.usuario}</td><td>${v.dispositivo} (S/N: ${v.serie_aparelho})</td>
      <td>${v.local}</td><td>${v.data_vinculo}</td>
      <td>
        <button onclick="termoVinculo(${v.id})" class="btn btn-light btn-sm"><i class="bi bi-file-earmark-text-fill"></i> Termo</button>
        <button onclick="editar(${v.id})" class="btn btn-light btn-sm"><i class="bi bi-pencil-square"></i> Editar</button>
        <button onclick="excluir(${v.id})" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Excluir</button>
      </td>
    </tr>`).join('');

    carregarSelects();
}

document.querySelector('#formVinculos').addEventListener('submit', async e => {
  e.preventDefault();
  const data = Object.fromEntries(new FormData(e.target).entries());
  await fetch('../api/vinculos/criar.php', { method: 'POST', body: JSON.stringify(data) });
  e.target.reset();
  listar();
});

async function excluir(id) {
  await fetch(`../api/vinculos/excluir.php?id=${id}`);
  listar();
}

listar();



document.querySelector('#campoVinculoBusca').addEventListener('input', e => {
  
  const termo = this.value.toLowerCase();
  const linhas = document.querySelectorAll('#tabelaVinculos tbody tr');
  console.log('Buscando por:', termo);

  linhas.forEach(linha => {
    const textoLinha = linha.textContent.toLowerCase();
    if (textoLinha.includes(termo)) {
      linha.style.display = ''; // mostra a linha
    } else {
      linha.style.display = 'none'; // oculta a linha
    }
  });
});


//CRIAR VÍNCULO
document.getElementById('btnCriarVinculo').addEventListener('click', async () => {
  const form = document.getElementById('formVinculos');
  const modal = bootstrap.Modal.getInstance(document.getElementById('modalVinculos'));
  const toastEl = document.getElementById('toastMensagem');
  const toastBody = toastEl.querySelector('.toast-body');
  const toast = new bootstrap.Toast(toastEl);

  if (!form.checkValidity()) {
    form.reportValidity();
    form.querySelector('select:invalid')?.focus();
    return;
  }

  const data = Object.fromEntries(new FormData(form).entries());

  try {
    const response = await fetch('../api/vinculos/criar.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    });

    const result = await response.json();

    if (response.ok) {
      toastEl.classList.remove('bg-danger');
      toastEl.classList.add('bg-success');
      toastBody.textContent = result.message || 'Vínculo criado com sucesso!';
      toast.show();

      modal.hide(); // fecha o modal
      form.reset();
      listar();

    } else {
      toastEl.classList.remove('bg-success');
      toastEl.classList.add('bg-danger');
      toastBody.textContent = result.message || 'Erro ao criar vínculo.';
      toast.show();

      // Foca no primeiro campo
      form.querySelector('select')?.focus();
    }

    

  } catch (error) {
    toastEl.classList.remove('bg-success');
    toastEl.classList.add('bg-danger');
    toastBody.textContent = 'Erro de conexão com o servidor.';
    toast.show();
    form.querySelector('select')?.focus();
  }
});


function termoVinculo(idVinculo) {

  const myModal = new bootstrap.Modal('#modalTermo');
  myModal.show();

  const iframe = document.getElementById('iFrameTermo');
  iframe.src = 'termo.php?id=' + idVinculo;
  
}

function Imprimir() {
  const iframe = document.getElementById('iFrameTermo');
  iframe.contentWindow.focus();
  iframe.contentWindow.print();
}

</script>

