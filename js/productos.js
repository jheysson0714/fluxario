(function(){
  const role = sessionStorage.getItem('fluxario_role');
  const user = sessionStorage.getItem('fluxario_user');
  const roleLabel = document.getElementById('db-role-label');
  const userLabel = document.getElementById('db-user-label');
  if(roleLabel){
    roleLabel.textContent = role === 'admin' ? 'Administrador' : 'Empleado';
    roleLabel.className = role === 'admin' ? 'badge text-bg-warning' : 'badge text-bg-secondary';
  }
  if(userLabel) userLabel.textContent = user || 'invitado@fluxario.com';

  const rowsEl = document.getElementById('product-rows');
  const emptyEl = document.getElementById('product-empty');
  const countEl = document.getElementById('pf-count');
  const searchInput = document.getElementById('db-search-input');
  const form = document.getElementById('product-form');
  const msg = document.getElementById('pf-msg');

  const params = new URLSearchParams(window.location.search);
  if(params.get('q') && searchInput) searchInput.value = params.get('q');

  function render(){
    const term = searchInput ? searchInput.value.trim().toLowerCase() : '';
    const all = Fluxario.getProducts();
    const filtered = term
      ? all.filter(p => p.name.toLowerCase().includes(term) || p.category.toLowerCase().includes(term))
      : all;

    countEl.textContent = all.length;
    rowsEl.innerHTML = '';
    emptyEl.style.display = filtered.length ? 'none' : 'block';

    filtered.forEach(p => {
      const low = p.qty > 0 && p.qty < Fluxario.LOW_STOCK;
      const out = p.qty === 0;
      const tag = out
        ? '<span class="badge text-bg-danger">Agotado</span>'
        : low
          ? '<span class="badge text-bg-warning">Bajo stock</span>'
          : '<span class="badge text-bg-success">Disponible</span>';
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="fw-medium">${p.name}</td>
        <td><span class="badge text-bg-light border text-body">${p.category}</span></td>
        <td>${p.qty}</td>
        <td>${tag}</td>
        <td class="text-end"><button data-id="${p.id}" class="btn btn-outline-danger btn-sm del-btn">Eliminar</button></td>
      `;
      rowsEl.appendChild(tr);
    });
  }

  if(searchInput) searchInput.addEventListener('input', render);

  form.addEventListener('submit', function(e){
    e.preventDefault();
    const name = document.getElementById('pf-name').value.trim();
    const category = document.getElementById('pf-category').value.trim();
    const qty = document.getElementById('pf-qty').value;
    if(!name || !category || qty === ''){ msg.textContent = 'Completa los tres campos.'; return; }
    Fluxario.addProduct({ name, category, qty });
    form.reset();
    msg.textContent = `"${name}" agregado al catálogo.`;
    render();
  });

  rowsEl.addEventListener('click', function(e){
    const btn = e.target.closest('.del-btn');
    if(!btn) return;
    Fluxario.deleteProduct(Number(btn.dataset.id));
    render();
  });

  render();
  Fluxario.onChange(render);
})();
