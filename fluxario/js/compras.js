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

  const productSel = document.getElementById('pu-product');
  const supplierSel = document.getElementById('pu-supplier');
  const realForm = document.getElementById('pur-form');
  const rowsEl = document.getElementById('pur-rows');
  const emptyEl = document.getElementById('pur-empty');
  const msg = document.getElementById('pu-msg');
  const searchInput = document.getElementById('db-search-input');

  if(searchInput){
    searchInput.addEventListener('keydown', function(e){
      if(e.key === 'Enter' && searchInput.value.trim()){
        window.location.href = 'productos.html?q=' + encodeURIComponent(searchInput.value.trim());
      }
    });
  }

  function fillSelects(){
    const products = Fluxario.getProducts();
    const suppliers = Fluxario.getSuppliers();
    productSel.innerHTML = products.map(p => `<option value="${p.id}">${p.name} (stock: ${p.qty})</option>`).join('')
      || '<option value="">No hay productos</option>';
    supplierSel.innerHTML = suppliers.map(s => `<option value="${s.id}">${s.name}</option>`).join('')
      || '<option value="">No hay proveedores</option>';
  }

  function renderHistory(){
    const list = Fluxario.getPurchases();
    rowsEl.innerHTML = '';
    emptyEl.style.display = list.length ? 'none' : 'block';
    list.forEach(c => {
      const tr = document.createElement('tr');
      const fecha = new Date(c.date).toLocaleDateString('es-CO');
      tr.innerHTML = `
        <td class="fw-medium">${c.productName}</td>
        <td>${c.supplierName}</td>
        <td>${c.qty}</td>
        <td>$${Number(c.total).toLocaleString('es-CO')}</td>
        <td class="text-body-secondary">${fecha}</td>
        <td class="text-end"><button data-id="${c.id}" class="btn btn-outline-danger btn-sm del-btn">Eliminar</button></td>
      `;
      rowsEl.appendChild(tr);
    });
  }

  function render(){ fillSelects(); renderHistory(); }

  realForm.addEventListener('submit', function(e){
    e.preventDefault();
    const products = Fluxario.getProducts();
    const suppliers = Fluxario.getSuppliers();
    const productId = Number(productSel.value);
    const supplierId = Number(supplierSel.value);
    const product = products.find(p => p.id === productId);
    const supplier = suppliers.find(s => s.id === supplierId);
    const qty = document.getElementById('pu-qty').value;
    const total = document.getElementById('pu-total').value || 0;
    if(!product || !supplier || !qty){ msg.textContent = 'Completa producto, proveedor y cantidad.'; return; }

    Fluxario.addPurchase({ productId, productName: product.name, supplierName: supplier.name, qty, total });
    msg.textContent = `Compra registrada: stock de "${product.name}" actualizado.`;
    realForm.reset();
    render();
  });

  rowsEl.addEventListener('click', function(e){
    const btn = e.target.closest('.del-btn');
    if(!btn) return;
    Fluxario.deletePurchase(Number(btn.dataset.id));
    render();
  });

  render();
  Fluxario.onChange(render);
})();
