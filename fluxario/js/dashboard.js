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

  const logout = document.getElementById('db-logout');
  if(logout){
    logout.addEventListener('click', function(e){
      e.preventDefault();
      sessionStorage.removeItem('fluxario_role');
      sessionStorage.removeItem('fluxario_user');
      window.location.href = 'index.html';
    });
  }

  const searchInput = document.getElementById('db-search-input');
  if(searchInput){
    searchInput.addEventListener('keydown', function(e){
      if(e.key === 'Enter' && searchInput.value.trim()){
        window.location.href = 'productos.html?q=' + encodeURIComponent(searchInput.value.trim());
      }
    });
  }

  function render(){
    if(!window.Fluxario || !document.getElementById('st-total')) return;
    const s = Fluxario.stats();

    document.getElementById('st-low').textContent = s.lowStock.length;
    document.getElementById('st-groups').textContent = s.categories.length;
    document.getElementById('st-total').textContent = s.total;
    document.getElementById('st-out').textContent = s.outOfStock.length;
    document.getElementById('st-available').textContent = s.available.toLocaleString('es-CO');
    document.getElementById('st-donut-pct').textContent = s.activePct + '%';

    const pb = document.getElementById('st-progress-bar');
    if(pb){
      pb.style.width = s.activePct + '%';
      pb.setAttribute('aria-valuenow', s.activePct);
    }

    document.getElementById('st-products').textContent = s.total;
    document.getElementById('st-purchases').textContent = s.purchases.length;
    document.getElementById('st-sales').textContent = s.sales.length;
    document.getElementById('st-alerts').textContent = s.alerts.length;

    const bs = document.getElementById('st-bestsellers');
    const badges = ['text-bg-primary', 'text-bg-warning'];
    bs.innerHTML = s.bestSellers.length ? s.bestSellers.map((p, i) => `
      <div class="d-flex align-items-center justify-content-between p-2 rounded bg-body-tertiary">
        <div class="d-flex align-items-center gap-2">
          <span class="badge ${badges[i % 2]} p-2">📦</span>
          <span class="fw-medium">${p.name}</span>
        </div>
        <span class="badge text-bg-secondary rounded-pill">${p.qty} vendidos</span>
      </div>
    `).join('') : '<p class="small text-body-secondary mb-0">Aún no hay ventas registradas.</p>';

    const lastPurchase = s.purchases[0];
    document.getElementById('st-last-purchase').innerHTML = lastPurchase ? `
      <ul class="list-group list-group-flush">
        <li class="list-group-item d-flex justify-content-between px-0"><span>${lastPurchase.productName}</span><b>${lastPurchase.qty} uds.</b></li>
        <li class="list-group-item d-flex justify-content-between px-0"><span>Proveedor</span><b>${lastPurchase.supplierName}</b></li>
        <li class="list-group-item d-flex justify-content-between px-0"><span>Costo total</span><b>$${Number(lastPurchase.total).toLocaleString('es-CO')}</b></li>
      </ul>
    ` : 'Aún no hay compras registradas.';

    const salesBody = document.getElementById('st-last-sales');
    const salesEmpty = document.getElementById('st-sales-empty');
    const lastSales = s.sales.slice(0, 3);
    salesEmpty.style.display = lastSales.length ? 'none' : 'block';
    salesBody.innerHTML = lastSales.map(v => `
      <tr><td>${v.productName}</td><td>${v.qty}</td><td>$${Number(v.total).toLocaleString('es-CO')}</td></tr>
    `).join('');
  }

  render();
  if(window.Fluxario) Fluxario.onChange(render);
})();
