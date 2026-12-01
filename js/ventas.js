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

  const productSel = document.getElementById('ve-product');
  const form = document.getElementById('ve-form');
  const rowsEl = document.getElementById('ve-rows');
  const emptyEl = document.getElementById('ve-empty');
  const msg = document.getElementById('ve-msg');
  const searchInput = document.getElementById('db-search-input');

  if(searchInput){
    searchInput.addEventListener('keydown', function(e){
      if(e.key === 'Enter' && searchInput.value.trim()){
        window.location.href = 'productos.html?q=' + encodeURIComponent(searchInput.value.trim());
      }
    });
  }

  function fillSelect(){
    const products = Fluxario.getProducts().filter(p => p.qty > 0);
    productSel.innerHTML = products.map(p => `<option value="${p.id}">${p.name} (disponibles: ${p.qty})</option>`).join('')
      || '<option value="">No hay existencias disponibles</option>';
  }

  function renderHistory(){
    const list = Fluxario.getSales();
    rowsEl.innerHTML = '';
    emptyEl.style.display = list.length ? 'none' : 'block';
    list.forEach(v => {
      const tr = document.createElement('tr');
      const fecha = new Date(v.date).toLocaleDateString('es-CO');
      tr.innerHTML = `
        <td class="fw-medium">${v.productName}</td>
        <td>${v.qty}</td>
        <td>$${Number(v.price).toLocaleString('es-CO')}</td>
        <td class="fw-semibold">$${Number(v.total).toLocaleString('es-CO')}</td>
        <td class="text-body-secondary">${fecha}</td>
        <td class="text-end"><button data-id="${v.id}" class="btn btn-outline-danger btn-sm del-btn">Eliminar</button></td>
      `;
      rowsEl.appendChild(tr);
    });
  }

  function render(){ fillSelect(); renderHistory(); }

  form.addEventListener('submit', function(e){
    e.preventDefault();
    const productId = Number(productSel.value);
    const product = Fluxario.getProducts().find(p => p.id === productId);
    const qty = document.getElementById('ve-qty').value;
    const price = document.getElementById('ve-price').value || 0;
    if(!product || !qty){
      msg.className = 'small text-danger mt-2 mb-0';
      msg.textContent = 'Completa producto y cantidad.';
      return;
    }

    const result = Fluxario.addSale({ productId, productName: product.name, qty, price });
    if(!result.ok){
      msg.className = 'small text-danger mt-2 mb-0';
      msg.textContent = result.error;
      return;
    }

    msg.className = 'small text-success mt-2 mb-0';
    msg.textContent = `Venta registrada: stock de "${product.name}" actualizado.`;
    form.reset();
    render();
  });

  rowsEl.addEventListener('click', function(e){
    const btn = e.target.closest('.del-btn');
    if(!btn) return;
    Fluxario.deleteSale(Number(btn.dataset.id));
    render();
  });

  render();
  Fluxario.onChange(render);
})();
