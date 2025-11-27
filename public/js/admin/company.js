// Preview de imagen al seleccionar archivo
document.getElementById('logoInput')?.addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            const img = document.querySelector('.logo-preview');
            if (img) {
                img.src = e.target.result;
            }
        }
        reader.readAsDataURL(file);
    }
});
