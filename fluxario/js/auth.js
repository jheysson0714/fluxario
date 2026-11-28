(function(){
  const modalEl = document.getElementById('login-modal');
  const bsModal = new bootstrap.Modal(modalEl);
  const openers = document.querySelectorAll('[data-open-login]');
  const form = document.getElementById('login-form');
  const msg = document.getElementById('login-msg');
  const sub = document.getElementById('login-sub');
  const tabs = document.querySelectorAll('.role-tab');
  const adminField = document.getElementById('admin-code-field');
  const adminInput = document.getElementById('login-code');
  const submitBtn = document.getElementById('login-submit');
  const emailLabel = document.getElementById('login-email-label');
  let role = 'empleado';

  function setRole(next){
    role = next;
    tabs.forEach(t => {
      const a = t.dataset.role === role;
      t.classList.toggle('active', a);
      t.setAttribute('aria-selected', a);
    });
    const isAdmin = role === 'admin';
    adminField.hidden = !isAdmin;
    adminInput.required = isAdmin;
    submitBtn.textContent = isAdmin ? 'Ingresar como administrador' : 'Ingresar como empleado';
    submitBtn.classList.toggle('btn-warning', isAdmin);
    submitBtn.classList.toggle('btn-primary', !isAdmin);
    emailLabel.textContent = isAdmin ? 'Correo o usuario administrador' : 'Correo';
    sub.textContent = isAdmin ? 'Acceso restringido: requiere código de administrador.' : 'Accede al panel de inventario de tu negocio.';
    msg.textContent = '';
  }
  tabs.forEach(t => t.addEventListener('click', () => setRole(t.dataset.role)));

  openers.forEach(btn => btn.addEventListener('click', function(e){
    if(e) e.preventDefault();
    setRole('empleado');
    bsModal.show();
  }));

  modalEl.addEventListener('shown.bs.modal', function(){
    document.getElementById('login-email').focus();
  });

  modalEl.addEventListener('hidden.bs.modal', function(){
    msg.textContent = '';
    form.reset();
    submitBtn.disabled = false;
  });

  form.addEventListener('submit', function(e){
    e.preventDefault();
    const email = document.getElementById('login-email').value.trim();
    const pass = document.getElementById('login-pass').value;
    if(!email || !pass){ msg.textContent = 'Completa correo y contraseña.'; return; }
    if(role === 'admin' && !adminInput.value.trim()){ msg.textContent = 'Ingresa el código de administrador.'; return; }

    msg.className = 'small text-primary mt-2 mb-0';
    msg.textContent = 'Validando credenciales…';
    submitBtn.disabled = true;
    setTimeout(function(){
      sessionStorage.setItem('fluxario_role', role);
      sessionStorage.setItem('fluxario_user', email);
      window.location.href = 'dashboard.html';
    }, 500);
  });
})();
