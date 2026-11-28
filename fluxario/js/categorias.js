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

  const rowsEl = document.getElementById('cat-rows');
  const form = document.getElementById('cat-form');
  const searchInput = document.getElementById('db-search-input');

  if(searchInput){
    searchInput.addEventListener('keydown', function(e){
      if(e.key === 'Enter' && searchInput.value.trim()){
        window.location.href = 'productos.html?q=' + encodeURIComponent(searchInput.value.trim());
      }
    });
  }

  function render(){
    const cats = Fluxario.getCategories();
    const products = Fluxario.getProducts();
    rowsEl.innerHTML = '';
    cats.forEach(c => {
      const count = products.filter(p => p.category === c.name).length;
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="fw-medium">${c.name}</td>
        <td class="text-body-secondary">${c.description || '—'}</td>
        <td><span class="badge text-bg-secondary rounded-pill">${count}</span></td>
        <td class="text-end"><button data-id="${c.id}" class="btn btn-outline-danger btn-sm del-btn">Eliminar</button></td>
      `;
      rowsEl.appendChild(tr);
    });
  }

  form.addEventListener('submit', function(e){
    e.preventDefault();
    const name = document.getElementById('cf-name').value.trim();
    const description = document.getElementById('cf-desc').value.trim();
    if(!name) return;
    Fluxario.addCategory({ name, description });
    form.reset();
    render();
  });

  rowsEl.addEventListener('click', function(e){
    const btn = e.target.closest('.del-btn');
    if(!btn) return;
    Fluxario.deleteCategory(Number(btn.dataset.id));
    render();
  });

  render();
  Fluxario.onChange(render);
})();
