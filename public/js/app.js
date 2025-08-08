(function () {
  // ---- Toast (lendo do JSON embutido) ----
  let successMsg = '';
  const successEl = document.getElementById('session-success');
  if (successEl && successEl.textContent) {
    try { successMsg = JSON.parse(successEl.textContent); } catch {}
  }
  const toast = document.getElementById('toast');
  if (toast && successMsg) {
    setTimeout(() => toast.classList.remove('is-visible'), 1500); 
  }

  // ---- Modal (DELETE only) ----
  const modal = document.getElementById('modal');
  const modalForm = document.getElementById('modal-form');
  const modalText = document.getElementById('modal-text');
  const modalMethodInput = modalForm ? modalForm.querySelector('input[name="_method"]') : null;

  document.addEventListener('click', (e) => {
    // abrir
    const openBtn = e.target.closest('[data-open-modal]');
    if (openBtn && modal && modalForm && modalText) {
      const action = openBtn.getAttribute('data-action');
      const msg    = openBtn.getAttribute('data-message') || 'Tem certeza?';
      const method = openBtn.getAttribute('data-method') || 'DELETE';

      modalForm.setAttribute('action', action);
      modalText.textContent = msg;
      if (modalMethodInput) modalMethodInput.value = method;

      modal.classList.add('is-open');
      return;
    }

    // fechar (botões com data-close-modal)
    if (e.target.matches('[data-close-modal]') && modal) {
      modal.classList.remove('is-open');
      return;
    }

    // fechar clicando no backdrop
    if (modal && e.target.classList.contains('modal__backdrop')) {
      modal.classList.remove('is-open');
      return;
    }
  });

  // fechar com ESC
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal?.classList.contains('is-open')) {
      modal.classList.remove('is-open');
    }
  });

  // ---- Busca local ----
  const searchInput = document.querySelector('[data-search]');
  if (searchInput) {
    const rows = Array.from(document.querySelectorAll('[data-row]'));
    searchInput.addEventListener('input', () => {
      const q = searchInput.value.trim().toLowerCase();
      rows.forEach(tr => {
        const hay = tr.getAttribute('data-haystack') || '';
        tr.style.display = hay.includes(q) ? '' : 'none';
      });
    });
  }
})();
