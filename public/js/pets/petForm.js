/*!
 * petForm.js — UX/UI PRO (2025) para formulario de mascotas
 * Foto con preview moderno, validación UX, radio-button pro, animaciones
 */

(() => {
  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

  /**
   * Foto — Preview con fade y validación de tipo/tamaño
   */
  function initPhotoPreview() {
    const input = $('#foto');
    const preview = $('#fotoPreview');
    if (!input || !preview) return;

    input.addEventListener('change', e => {
      const file = input.files?.[0];
      if (!file) return;

      // Validar tipo
      const validTypes = ['image/jpeg', 'image/png', 'image/webp'];
      if (!validTypes.includes(file.type)) {
        alert('Formato no permitido. Solo JPG, JPEG, PNG o WEBP.');
        input.value = '';
        return;
      }

      // Validar tamaño (máx 5 MB)
      const maxSizeMB = 5;
      if (file.size > maxSizeMB * 1024 * 1024) {
        alert(`El archivo supera ${maxSizeMB} MB.`);
        input.value = '';
        return;
      }

      // Animación de carga
      preview.classList.add('loading');

      // Previsualizar
      const reader = new FileReader();
      reader.onload = ev => {
        preview.src = ev.target.result;
        setTimeout(() => { preview.classList.remove('loading'); }, 220);
      };
      reader.readAsDataURL(file);
    });
  }

  /**
   * Validación general moderna (enfoca campo error)
   */
  function initValidation() {
    const forms = $$('.needs-validation');
    forms.forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
          const firstInvalid = form.querySelector(':invalid');
          if (firstInvalid) firstInvalid.focus({ preventScroll: false });
        }
        form.classList.add('was-validated');
      }, false);
    });
  }

  /**
   * Hover indicativo en botones de sexo (micro-animaciones)
   */
  function initSexHover() {
    const buttons = $$('.sex-toggle .btn');
    buttons.forEach(btn => {
      btn.addEventListener('mouseenter', () => {
        btn.style.transform = 'translateY(-2px) scale(1.03)';
      });
      btn.addEventListener('mouseleave', () => {
        btn.style.transform = '';
      });
    });
  }

  /**
   * (Opcional) Contador de caracteres en Observaciones
   */
  function initObservacionesCounter() {
    const textarea = $('#observaciones');
    if (!textarea) return;
    let counter = document.createElement('div');
    counter.className = 'obs-counter';
    counter.style.cssText = 'text-align:right;font-size:0.94em;color:#7ab8a1;padding-top:0.12em;';
    textarea.parentNode.appendChild(counter);

    const update = () => {
      counter.textContent = `${textarea.value.length}/500 caracteres`;
    };
    textarea.addEventListener('input', update);
    update();
  }

  /**
   * Toggle de Esterilización - Muestra/oculta fecha
   */
  function initEsterilizadoToggle() {
    const checkbox = $('#esterilizado');
    const dateField = $('#fecha_esterilizacion_field');

    if (!checkbox || !dateField) return;

    checkbox.addEventListener('change', function () {
      dateField.style.display = this.checked ? 'block' : 'none';
    });
  }

  // INIT
  document.addEventListener('DOMContentLoaded', () => {
    initPhotoPreview();
    initValidation();
    initSexHover();
    initObservacionesCounter();
    initEsterilizadoToggle();
  });
})();

