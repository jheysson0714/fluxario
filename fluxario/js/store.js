const Fluxario = (function(){
  const KEYS = {
    products: 'fluxario_products',
    categories: 'fluxario_categories',
    suppliers: 'fluxario_suppliers',
    purchases: 'fluxario_purchases',
    sales: 'fluxario_sales',
    users: 'fluxario_users',
    dismissed: 'fluxario_dismissed_alerts'
  };
  const LOW_STOCK = 10;
  const channel = ('BroadcastChannel' in window) ? new BroadcastChannel('fluxario') : null;

  const DEFAULTS = {
    products: [
      { id: 1, name: 'Filamento PLA 1kg', category: 'Insumos', qty: 42 },
      { id: 2, name: 'Tornillería M4',    category: 'Insumos', qty: 6  },
      { id: 3, name: 'Kit de empaque',    category: 'Empaque', qty: 118 },
      { id: 4, name: 'Resina UV 500ml',   category: 'Insumos', qty: 21 },
      { id: 5, name: 'Caja corrugada S',  category: 'Empaque', qty: 4  }
    ],
    categories: [
      { id: 1, name: 'Insumos', description: 'Materia prima de impresión' },
      { id: 2, name: 'Empaque', description: 'Material para despacho' }
    ],
    suppliers: [
      { id: 1, name: 'Distribuidora ABC', contact: 'Juan Pérez', phone: '3001234567' },
      { id: 2, name: 'Insumos del Valle', contact: 'Laura Gómez', phone: '3109876543' }
    ],
    purchases: [],
    sales: [],
    users: [
      { id: 1, name: 'David Rey', email: 'david@fluxario.com', role: 'administrador',
        permissions: { productos:true, categorias:true, proveedores:true, compras:true, ventas:true, reportes:true, usuarios:true } },
      { id: 2, name: 'Camila Ruiz', email: 'camila@fluxario.com', role: 'empleado',
        permissions: { productos:true, categorias:false, proveedores:false, compras:true, ventas:true, reportes:false, usuarios:false } }
    ],
    dismissed: []
  };

  function getList(key){
    const raw = localStorage.getItem(KEYS[key]);
    if(!raw){ localStorage.setItem(KEYS[key], JSON.stringify(DEFAULTS[key])); return clone(DEFAULTS[key]); }
    try{ return JSON.parse(raw); } catch(e){ return clone(DEFAULTS[key]); }
  }
  function saveList(key, list){
    localStorage.setItem(KEYS[key], JSON.stringify(list));
    if(channel) channel.postMessage({ key, t: Date.now() });
  }
  function clone(x){ return JSON.parse(JSON.stringify(x)); }

  // ---- PRODUCTOS ----
  function getProducts(){ return getList('products'); }
  function addProduct(p){
    const list = getProducts();
    list.push({ id: Date.now(), name: p.name, category: p.category || 'Sin categoría', qty: Number(p.qty) || 0 });
    saveList('products', list); return list;
  }
  function deleteProduct(id){ saveList('products', getProducts().filter(p => p.id !== id)); }
  function adjustStock(productId, delta){
    const list = getProducts();
    const p = list.find(x => x.id === productId);
    if(p) p.qty = Math.max(0, p.qty + delta);
    saveList('products', list);
    return p;
  }

  // ---- CATEGORÍAS ----
  function getCategories(){ return getList('categories'); }
  function addCategory(c){
    const list = getCategories();
    list.push({ id: Date.now(), name: c.name, description: c.description || '' });
    saveList('categories', list); return list;
  }
  function deleteCategory(id){ saveList('categories', getCategories().filter(c => c.id !== id)); }

  // ---- PROVEEDORES ----
  function getSuppliers(){ return getList('suppliers'); }
  function addSupplier(s){
    const list = getSuppliers();
    list.push({ id: Date.now(), name: s.name, contact: s.contact || '', phone: s.phone || '' });
    saveList('suppliers', list); return list;
  }
  function deleteSupplier(id){ saveList('suppliers', getSuppliers().filter(s => s.id !== id)); }

  // ---- COMPRAS (suman stock) ----
  function getPurchases(){ return getList('purchases'); }
  function addPurchase(c){
    const qty = Number(c.qty) || 0;
    const list = getPurchases();
    list.unshift({ id: Date.now(), productId: c.productId, productName: c.productName, supplierName: c.supplierName, qty, total: Number(c.total) || 0, date: new Date().toISOString() });
    saveList('purchases', list);
    adjustStock(c.productId, qty);
    return list;
  }
  function deletePurchase(id){
    const list = getPurchases();
    const found = list.find(c => c.id === id);
    if(found) adjustStock(found.productId, -found.qty);
    saveList('purchases', list.filter(c => c.id !== id));
  }

  // ---- VENTAS (restan stock, validan existencias) ----
  function getSales(){ return getList('sales'); }
  function addSale(v){
    const qty = Number(v.qty) || 0;
    const products = getProducts();
    const prod = products.find(p => p.id === v.productId);
    if(!prod) return { ok:false, error: 'Producto no encontrado.' };
    if(qty > prod.qty) return { ok:false, error: `Solo hay ${prod.qty} unidades disponibles.` };
    const list = getSales();
    list.unshift({ id: Date.now(), productId: v.productId, productName: v.productName, qty, price: Number(v.price) || 0, total: qty * (Number(v.price) || 0), date: new Date().toISOString() });
    saveList('sales', list);
    adjustStock(v.productId, -qty);
    return { ok:true };
  }
  function deleteSale(id){
    const list = getSales();
    const found = list.find(s => s.id === id);
    if(found) adjustStock(found.productId, found.qty);
    saveList('sales', list.filter(s => s.id !== id));
  }

  // ---- USUARIOS Y PERMISOS ----
  function getUsers(){ return getList('users'); }
  function addUser(u){
    const list = getUsers();
    list.push({ id: Date.now(), name: u.name, email: u.email, role: 'empleado',
      permissions: { productos:true, categorias:false, proveedores:false, compras:false, ventas:false, reportes:false, usuarios:false } });
    saveList('users', list); return list;
  }
  function deleteUser(id){ saveList('users', getUsers().filter(u => u.id !== id)); }
  function togglePermission(userId, module){
    const list = getUsers();
    const u = list.find(x => x.id === userId);
    if(u && u.role !== 'administrador') u.permissions[module] = !u.permissions[module];
    saveList('users', list);
    return list;
  }

  // ---- ALERTAS ----
  function getDismissed(){ return getList('dismissed'); }
  function dismissAlert(signature){
    const list = getDismissed();
    if(!list.includes(signature)) list.push(signature);
    saveList('dismissed', list);
  }
  function getAlerts(){
    const products = getProducts();
    const dismissed = getDismissed();
    return products
      .filter(p => p.qty < LOW_STOCK)
      .map(p => ({ product: p, signature: `${p.id}:${p.qty}`, level: p.qty === 0 ? 'agotado' : 'bajo' }))
      .filter(a => !dismissed.includes(a.signature));
  }

  // ---- ESTADÍSTICAS DEL PANEL ----
  function stats(){
    const products = getProducts();
    const total = products.length;
    const lowStock = products.filter(p => p.qty > 0 && p.qty < LOW_STOCK);
    const outOfStock = products.filter(p => p.qty === 0);
    const active = products.filter(p => p.qty > 0);
    const categories = getCategories();
    const suppliers = getSuppliers();
    const purchases = getPurchases();
    const sales = getSales();
    const available = products.reduce((s, p) => s + p.qty, 0);
    const activePct = total ? Math.round((active.length / total) * 100) : 0;

    const soldByProduct = {};
    sales.forEach(s => { soldByProduct[s.productId] = (soldByProduct[s.productId] || 0) + s.qty; });
    const bestSellers = Object.keys(soldByProduct)
      .map(id => ({ name: (products.find(p => p.id == id) || {}).name || '—', qty: soldByProduct[id] }))
      .sort((a, b) => b.qty - a.qty).slice(0, 2);

    return {
      total, lowStock, outOfStock, categories, suppliers, purchases, sales,
      available, activePct, bestSellers,
      totalVentas: sales.reduce((s, v) => s + v.total, 0),
      alerts: getAlerts()
    };
  }

  // ---- TIEMPO REAL ----
  // Avisa a quien se suscriba cuando cualquier módulo cambie datos (misma pestaña u otra).
  function onChange(cb){
    if(channel) channel.onmessage = cb;
    window.addEventListener('storage', cb);
    window.addEventListener('focus', cb);
  }

  return {
    getProducts, addProduct, deleteProduct, adjustStock,
    getCategories, addCategory, deleteCategory,
    getSuppliers, addSupplier, deleteSupplier,
    getPurchases, addPurchase, deletePurchase,
    getSales, addSale, deleteSale,
    getUsers, addUser, deleteUser, togglePermission,
    getAlerts, dismissAlert,
    stats, onChange, LOW_STOCK
  };
})();
