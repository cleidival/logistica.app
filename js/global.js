function showToast(message, isSuccess = true) {
  const toastEl = document.getElementById('toastMensagem');
  const toastBody = toastEl.querySelector('.toast-body');
  toastBody.textContent = message;
  toastEl.classList.remove('bg-success', 'bg-danger');
  toastEl.classList.add(isSuccess ? 'bg-success' : 'bg-danger');
  const toast = new bootstrap.Toast(toastEl);
  toast.show();
}



function filtrarTabela(fieldSelector, tableSelector) {
    console.log('Iniciando filtro na tabela:', tableSelector);
  
  const termo = fieldSelector.value.toLowerCase();
  const linhas = document.querySelectorAll(tableSelector +' tbody tr');
  console.log('Buscando por:', termo);

  linhas.forEach(linha => {
    const textoLinha = linha.textContent.toLowerCase();
    if (textoLinha.includes(termo)) {
      linha.style.display = ''; // mostra a linha
    } else {
      linha.style.display = 'none'; // oculta a linha
    }
  });


}