// User Form - Password Toggle and Validation
function togglePasswordBlock() {
    const block = document.getElementById('passwordFields');
    const btn = document.getElementById('togglePasswordBlockBtn');
    const isHidden = block.style.display === 'none';
    block.style.display = isHidden ? 'block' : 'none';
    btn.innerHTML = isHidden
        ? '<i class="fas fa-times mr-1"></i> No cambiar contraseña'
        : '<i class="fas fa-key mr-1"></i> Cambiar contraseña';
}

function reveal(id, btnId) {
    const el = document.getElementById(id);
    const btn = document.getElementById(btnId);
    if (el.type === 'password') {
        el.type = 'text';
        btn.innerHTML = '<i class="fas fa-eye-slash"></i>';
        btn.setAttribute('title', 'Ocultar');
    } else {
        el.type = 'password';
        btn.innerHTML = '<i class="fas fa-eye"></i>';
        btn.setAttribute('title', 'Mostrar');
    }
}
