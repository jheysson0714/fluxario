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

  const listEl = document.getElementById('al-list');
  const emptyEl = document.getElementById('al-empty');
  const countEl = document.getElementById('al-count');
  const searchInput = document.getElementById('db-search-input');

  if(searchInput){
    searchInput.addEventListener('keydown', function(e){
      if(e.key === 'Enter' && searchInput.value.trim()){
        window.location.href = 'productos.html?q=' + encodeURIComponent(searchInput.value.trim());
      }
    });
  }

  function render(){
    const alerts = Fluxario.getAlerts();
    countEl.textContent = alerts.length;
    emptyEl.style.display = alerts.length ? 'none' : 'block';

    const byCategory = {};
    alerts.forEach(a => {
      const cat = a.product.category || 'Sin categoría';
      (byCategory[cat] = byCategory[cat] || []).push(a);
    });

    listEl.innerHTML = Object.keys(byCategory).map(cat => `
      <div>
        <h6 class="text-uppercase small fw-bold text-body-secondary mb-2">${cat}</h6>
        <ul class="list-group">
          ${byCategory[cat].map(a => `
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="badge ${a.level === 'agotado' ? 'text-bg-danger' : 'text-bg-warning'}">${a.level === 'agotado' ? 'Agotado' : 'Bajo stock'}</span>
                <span class="fw-medium">${a.product.name}</span>
                <span class="small text-body-secondary">(${a.product.qty} uds.)</span>
              </div>
              <button class="btn btn-outline-secondary btn-sm dismiss-btn" data-sig="${a.signature}">Descartar</button>
            </li>
          `).join('')}
        </ul>
      </div>
    `).join('');
  }

  listEl.addEventListener('click', function(e){
    const btn = e.target.closest('.dismiss-btn');
    if(!btn) return;
    Fluxario.dismissAlert(btn.dataset.sig);
    render();
  });

  render();
  Fluxario.onChange(render);
})();
