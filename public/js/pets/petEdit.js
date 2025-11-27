/*!
 * petForm.js — UX/UI para formulario de mascotas
 * - Preview de foto con validaciones
 * - Validación Bootstrap-like + foco en primer error
 * - Alerta de cambios sin guardar
 * - Barra de progreso indeterminada al enviar
 */

(() => {
  const $  = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

  let isSubmitting = false;
  let isDirty = false;

  /** =========== PREVIEW FOTO (+ validación) =========== */
  function initPhotoPreview() {
    const input = $('#foto');
    const preview = $('#fotoPreview');
    if (!input || !preview) return;

    input.addEventListener('change', () => {
      const file = input.files?.[0];
      if (!file) return;

      const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
      if (!validTypes.includes(file.type)) {
        alert('Formato no permitido. Use JPG/PNG/WEBP.');
        input.value = '';
        return;
      }
      const maxMB = 5;
      if (file.size > maxMB * 1024 * 1024) {
        alert(`El archivo supera ${maxMB} MB.`);
        input.value = '';
        return;
      }

      const reader = new FileReader();
      preview.style.opacity = '0.4';
      reader.onload = e => {
        preview.src = e.target.result;
        setTimeout(() => { preview.style.opacity = '1'; }, 120);
      };
      reader.readAsDataURL(file);
      markDirty();
    });
  }

  /** =========== VALIDACIÓN GENERAL =========== */
  function initValidation() {
    const forms = $$('.needs-validation');
    forms.forEach(form => {
      form.addEventListener('submit', (ev) => {
        if (!form.checkValidity()) {
          ev.preventDefault();
          ev.stopPropagation();
          const firstInvalid = form.querySelector(':invalid');
          if (firstInvalid) firstInvalid.focus({ preventScroll: false });
        } else {
          startSubmittingUI(form);
        }
        form.classList.add('was-validated');
      }, false);
    });
  }

  /** =========== DIRTY CHECK =========== */
  function markDirty() {
    isDirty = true;
  }
  function initDirtyCheck() {
    const form = $('.pet-form form');
    if (!form) return;
    // marca sucio ante cualquier cambio
    $$('.pet-form input, .pet-form select, .pet-form textarea').forEach(el => {
      el.addEventListener('input', markDirty);
      el.addEventListener('change', markDirty);
    });

    // Si se está enviando, no avisar
    window.addEventListener('beforeunload', (e) => {
      if (isDirty && !isSubmitting) {
        e.preventDefault();
        e.returnValue = ''; // requerido por navegadores
        return '';
      }
    });
  }

  /** =========== PROGRESO AL ENVIAR (indeterminado) =========== */
  function createProgressBar() {
    let bar = $('#pf-progress');
    if (bar) return bar;
    const container = document.createElement('div');
    container.id = 'pf-progress';
    container.className = 'pf-progress';
    container.innerHTML = `
      <div class="pf-progress__track">
        <div class="pf-progress__bar"></div>
      </div>
      <span class="pf-progress__label">Enviando…</span>
    `;
    // Insertamos arriba del formulario
    const cardBody = $('.pet-form .card-body');
    if (cardBody) {
      cardBody.prepend(container);
    } else {
      document.body.prepend(container);
    }
    return container;
  }

  function startSubmittingUI(form) {
    if (isSubmitting) return;
    isSubmitting = true;

    // Desactivar controles para evitar doble envío
    const submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.dataset.originalText = submitBtn.innerHTML;
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enviando…';
    }
    createProgressBar().classList.add('is-visible');
  }

  /** =========== MICRO-UX: edad / hover sexo =========== */
  function initAgeFormat() {
    const edadInput = $('#edad');
    if (!edadInput) return;
    edadInput.addEventListener('input', () => {
      let value = edadInput.value.replace(/[^0-9a-záéíóúñ\s]/gi, '').trimStart();
      edadInput.value = value;
    });
  }
  function initSexHover() {
    $$('.sex-toggle .btn').forEach(btn => {
      btn.addEventListener('mouseenter', () => { btn.style.transform = 'translateY(-1px)'; });
      btn.addEventListener('mouseleave', () => { btn.style.transform = 'translateY(0)'; });
    });
  }

  /** =========== INIT =========== */
  document.addEventListener('DOMContentLoaded', () => {
    initPhotoPreview();
    initValidation();
    initDirtyCheck();
    initAgeFormat();
    initSexHover();
  });
})();
