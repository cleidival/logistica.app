

  <div class="container">
    <h3 class="text-center mb-4">📦 Controle de Cargas do Dia</h3>

    <form id="formCarga" class="row g-3">
      <div class="col-md-3">
        <label class="form-label">Data</label>
        <input type="date" name="data_carga" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Tarefa</label>
        <select name="tarefa" class="form-control">
          <option>SEPARACAO</option>
          <option>CONFERENCIA</option>
          <option>CAMINHAO</option>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Valores</label>
        <input type="number" name="aguardando" placeholder="Aguardando" class="form-control mb-1">
        <input type="number" name="iniciada" placeholder="Iniciada" class="form-control mb-1">
        <input type="number" name="concluida" placeholder="Concluída" class="form-control mb-1">
      </div>
      <div class="col-md-12 text-end">
        <button class="btn btn-primary">Salvar</button>
      </div>
    </form>

    <hr>

    <table class="table table-bordered mt-4 text-center" id="tabelaCargas">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Data</th>
          <th>Tarefa</th>
          <th>Aguardando</th>
          <th>Iniciada</th>
          <th>Concluída</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>

    <div class="text-center mt-4">
      <a href="relatorio.php" target="_blank" class="btn btn-success">Gerar Relatório do Dia</a>
    </div>
  </div>

  <script>
  async function listarCargas() {
    const res = await fetch('api/carga/listar.php');
    const cargas = await res.json();
    const tbody = document.querySelector('#tabelaCargas tbody');
    tbody.innerHTML = cargas.map(c =>
      `<tr>
        <td>${c.id}</td>
        <td>${c.data_carga}</td>
        <td>${c.tarefa}</td>
        <td>${c.aguardando}</td>
        <td>${c.iniciada}</td>
        <td>${c.concluida}</td>
        <td><button onclick="excluir(${c.id})" class="btn btn-danger btn-sm">Excluir</button></td>
      </tr>`
    ).join('');
  }

  document.querySelector('#formCarga').addEventListener('submit', async e => {
    e.preventDefault();
    const formData = Object.fromEntries(new FormData(e.target).entries());
    await fetch('api/carga/criar.php', {
      method: 'POST',
      body: JSON.stringify(formData)
    });
    e.target.reset();
    listarCargas();
  });

  async function excluir(id) {
    await fetch(`api/carga/excluir.php?id=${id}`);
    listarCargas();
  }

  listarCargas();
  </script>

