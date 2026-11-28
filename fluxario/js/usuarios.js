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

  const blocked = document.getElementById('usr-blocked');
  const content = document.getElementById('usr-content');
  const isAdmin = role === 'admin';
  blocked.style.display = isAdmin ? 'none' : 'block';
  content.style.display = isAdmin ? 'block' : 'none';
  if(!isAdmin) return;

  const rowsEl = document.getElementById('usr-rows');
  const form = document.getElementById('usr-form');
  const searchInput = document.getElementById('db-search-input');
  const MODULES = ['productos', 'categorias', 'proveedores', 'compras', 'ventas', 'reportes'];

  if(searchInput){
    searchInput.addEventListener('keydown', function(e){
      if(e.key === 'Enter' && searchInput.value.trim()){
        window.location.href = 'productos.html?q=' + encodeURIComponent(searchInput.value.trim());
      }
    });
  }

  function pill(active){
    return `<span class="badge ${active ? 'text-bg-success' : 'text-bg-secondary'}">${active ? 'Sí' : 'No'}</span>`;
  }

  function render(){
    const users = Fluxario.getUsers();
    rowsEl.innerHTML = '';
    users.forEach(u => {
      const isUserAdmin = u.role === 'administrador';
      const cells = MODULES.map(m => {
        if(isUserAdmin) return `<td>${pill(true)}</td>`;
        return `<td><button type="button" class="btn btn-link p-0 text-decoration-none perm-btn" data-user="${u.id}" data-mod="${m}">${pill(u.permissions[m])}</button></td>`;
      }).join('');
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td><div class="fw-medium">${u.name}</div><div class="small text-body-secondary">${u.email}</div></td>
        <td class="text-capitalize">${u.role}</td>
        ${cells}
        <td class="text-end">${isUserAdmin ? '' : `<button data-id="${u.id}" class="btn btn-outline-danger btn-sm del-btn">Eliminar</button>`}</td>
      `;
      rowsEl.appendChild(tr);
    });
  }

  form.addEventListener('submit', function(e){
    e.preventDefault();
    const name = document.getElementById('uf-name').value.trim();
    const email = document.getElementById('uf-email').value.trim();
    if(!name || !email) return;
    Fluxario.addUser({ name, email });
    form.reset();
    render();
  });

  rowsEl.addEventListener('click', function(e){
    const permBtn = e.target.closest('.perm-btn');
    if(permBtn){
      Fluxario.togglePermission(Number(permBtn.dataset.user), permBtn.dataset.mod);
      render();
      return;
    }
    const delBtn = e.target.closest('.del-btn');
    if(delBtn){
      Fluxario.deleteUser(Number(delBtn.dataset.id));
      render();
    }
  });

  render();
  Fluxario.onChange(render);
})();
