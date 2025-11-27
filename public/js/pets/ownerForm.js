/*!
 * ownerForm.js — Interacciones modernas para el formulario del propietario
 * Toggle animado, máscara de teléfono, tooltips Bootstrap y búsqueda DNI
 */

(() => {
  'use strict';

  // Utilidades
  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
  const STORAGE_KEY = 'ownerFormCollapsed';

  // FUNCIÓN DE COLAPSO/EXPANSIÓN SUAVE
function toggleCollapse(element, show) {
  if (!element) return;
  const isCurrentlyCollapsed = element.classList.contains('collapsed');
  if ((show && !isCurrentlyCollapsed) || (!show && isCurrentlyCollapsed)) {
    return;
  }
  if (show) {
    // Expandir
    element.classList.remove('collapsed');
    element.style.overflow = 'hidden';
    element.style.pointerEvents = 'auto'; // <-- LÍNEA CLAVE
    const targetHeight = element.scrollHeight;
    element.style.maxHeight = '0px';
    element.classList.add('is-collapsing');
    requestAnimationFrame(() => {
      element.style.maxHeight = `${targetHeight}px`;
    });
    const handleTransitionEnd = () => {
      element.classList.remove('is-collapsing');
      element.style.maxHeight = '';
      element.style.overflow = '';
      element.style.pointerEvents = 'auto'; // <-- TAMBIÉN AQUÍ
      element.removeEventListener('transitionend', handleTransitionEnd);
    };
    element.addEventListener('transitionend', handleTransitionEnd);
  } else {
    // Colapsar
    const currentHeight = element.scrollHeight;
    element.style.maxHeight = `${currentHeight}px`;
    element.style.overflow = 'hidden';
    element.classList.add('is-collapsing');
    requestAnimationFrame(() => {
      requestAnimationFrame(() => {
        element.style.maxHeight = '0px';
      });
    });
    const handleTransitionEnd = () => {
      element.classList.remove('is-collapsing');
      element.classList.add('collapsed');
      element.style.maxHeight = '';
      // pointer-events NONE se aplica por la clase .collapsed en el CSS
      element.removeEventListener('transitionend', handleTransitionEnd);
    };
    element.addEventListener('transitionend', handleTransitionEnd);
  }
}

  // INICIALIZACIÓN DEL TOGGLE
  function initFormToggle() {
    const toggleBtn = $('#buttonForm');
    const eyeIcon = $('#eyeIcon');
    if (!toggleBtn) return;
    const targetSelector = toggleBtn.getAttribute('data-target');
    const formContainer = targetSelector ? $(targetSelector) : $('#ownerForm');
    if (!formContainer) return;

    // Restaurar estado desde sessionStorage
    let isCollapsed = false;
    try {
      isCollapsed = sessionStorage.getItem(STORAGE_KEY) === '1';
    } catch (e) {
      console.warn('sessionStorage no disponible:', e);
    }

    // Establecer estado inicial
    if (isCollapsed) {
      formContainer.classList.add('collapsed');
      toggleBtn.setAttribute('aria-expanded', 'false');
      formContainer.setAttribute('aria-hidden', 'true');
      const btnText = $('#btnTextOwner');
      if (btnText) btnText.textContent = 'Mostrar registro del propietario';
      if (eyeIcon) eyeIcon.src = '/icons/owner/ojito-cerrado.png';
    } else {
      toggleBtn.setAttribute('aria-expanded', 'true');
      formContainer.setAttribute('aria-hidden', 'false');
      if (eyeIcon) eyeIcon.src = '/icons/owner/ojito-abierto.png';
    }

    // Event listener del toggle
    toggleBtn.addEventListener('click', () => {
      const isExpanded = toggleBtn.getAttribute('aria-expanded') === 'true';
      const newState = !isExpanded;

      toggleCollapse(formContainer, newState);

      toggleBtn.setAttribute('aria-expanded', String(newState));
      formContainer.setAttribute('aria-hidden', String(!newState));

      const btnText = $('#btnTextOwner');
      if (btnText) {
        btnText.textContent = newState
          ? 'Omitir registro del propietario'
          : 'Mostrar registro del propietario';
      }

      // CAMBIO DE IMAGEN
      if (eyeIcon) {
        eyeIcon.src = newState
          ? '/icons/owner/ojito-abierto.png'
          : '/icons/owner/ojito-cerrado.png';
      }

      // Guardar estado
      try {
        sessionStorage.setItem(STORAGE_KEY, newState ? '0' : '1');
      } catch (e) {
        console.warn('No se pudo guardar el estado:', e);
      }
    });
  }

  // MÁSCARA PARA TELÉFONO (9 dígitos)
  function initPhoneMask() {
    const phoneInput = $('#telefono');
    if (!phoneInput || phoneInput.getAttribute('data-mask') !== 'phone') return;

    const PHONE_LENGTH = 9;
    const sanitize = (value) => {
      return (value || '').replace(/\D+/g, '').slice(0, PHONE_LENGTH);
    };

    const updateValidity = () => {
      const value = phoneInput.value;
      if (value.length === PHONE_LENGTH) {
        phoneInput.setCustomValidity('');
      } else if (value.length > 0) {
        phoneInput.setCustomValidity(`El teléfono debe tener exactamente ${PHONE_LENGTH} dígitos`);
      } else {
        phoneInput.setCustomValidity('');
      }
    };

    const handleInput = () => {
      const sanitized = sanitize(phoneInput.value);
      if (phoneInput.value !== sanitized) {
        phoneInput.value = sanitized;
      }
      updateValidity();
    };

    ['input', 'change', 'blur', 'paste'].forEach(eventType => {
      phoneInput.addEventListener(eventType, handleInput);
    });

    // Sanitizar valor inicial
    phoneInput.value = sanitize(phoneInput.value);
    updateValidity();
  }

  // TOOLTIPS DE BOOTSTRAP
  function initTooltips() {
    if (window.bootstrap && bootstrap.Tooltip) {
      $$('[data-bs-toggle="tooltip"]').forEach(el => {
        try {
          new bootstrap.Tooltip(el);
        } catch (e) {
          console.warn('Error inicializando tooltip:', e);
        }
      });
      return;
    }
    if (window.jQuery && typeof jQuery.fn.tooltip === 'function') {
      try {
        jQuery('[data-toggle="tooltip"]').tooltip();
      } catch (e) {
        console.warn('Error inicializando tooltips con jQuery:', e);
      }
    }
  }

  // BÚSQUEDA DE DNI CON RENIEC
  function initDniSearch() {
    const dniInput = $('#dni');
    const searchBtn = $('#buscarDni');
    if (!dniInput || !searchBtn) return;

    const validarDni = (dni) => /^\d{8}$/.test(dni);

    const mostrarMensaje = (mensaje, tipo = 'error') => {
      const existingAlert = dniInput.closest('.of-field-group')?.querySelector('.of-alert');
      if (existingAlert) existingAlert.remove();

      const alertDiv = document.createElement('div');
      alertDiv.className = `of-alert of-alert--${tipo}`;
      alertDiv.innerHTML = `
        <i class="fas fa-${tipo === 'error' ? 'exclamation-circle' : 'check-circle'}"></i>
        <span>${mensaje}</span>
      `;
      const fieldGroup = dniInput.closest('.of-field-group');
      if (fieldGroup) {
        fieldGroup.appendChild(alertDiv);
        setTimeout(() => {
          alertDiv.style.animation = 'ofFadeOut 0.3s ease-out forwards';
          setTimeout(() => alertDiv.remove(), 300);
        }, 5000);
      }
    };

    const setFieldValue = (id, value) => {
      const element = $(id);
      if (!element || value === undefined || value === null) return;
      if (element.tagName === 'SELECT') {
        const normalizedValue = String(value).toUpperCase().trim();
        for (let i = 0; i < element.options.length; i++) {
          const optionValue = String(element.options[i].value).toUpperCase().trim();
          if (optionValue === normalizedValue) {
            element.selectedIndex = i;
            element.dispatchEvent(new Event('change', { bubbles: true }));
            return;
          }
        }
        element.selectedIndex = 0;
      } else {
        element.value = value;
        element.dispatchEvent(new Event('input', { bubbles: true }));
      }
    };

    const procesarRespuesta = (data) => {
      if (!data.success || !data.data) {
        mostrarMensaje(data.mensaje || 'No se encontró información con ese DNI', 'error');
        return;
      }
      const info = data.data;
      const camposMap = {
        nombre: info.nombres,
        apellido_paterno: info.apellido_paterno,
        apellido_materno: info.apellido_materno,
        direccion: info.direccion,
        fecha_nacimiento: info.fecha_nacimiento,
        sexo: info.sexo,
        estado_civil: info.estado_civil,
        ubigeo_direccion: info.ubigeo_direccion
      };

      Object.entries(camposMap).forEach(([fieldId, value]) => {
        if (value) {
          setFieldValue(`#${fieldId}`, value);
        }
      });

      mostrarMensaje('Datos cargados exitosamente desde RENIEC', 'success');
      $$('.of-input').forEach(input => {
        if (input.value) {
          input.classList.add('of-input--success');
          setTimeout(() => input.classList.remove('of-input--success'), 1000);
        }
      });
    };

    const buscarDni = async () => {
      const dni = dniInput.value.trim();
      if (!validarDni(dni)) {
        mostrarMensaje('El DNI debe tener exactamente 8 dígitos', 'error');
        dniInput.focus();
        return;
      }
      searchBtn.disabled = true;
      searchBtn.classList.add('dni-loading');
      const originalHTML = searchBtn.innerHTML;
      searchBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Buscando...</span>';
      try {
        const response = await fetch(`/api/reniec/buscar/${dni}`);
        const data = await response.json();
        if (!response.ok) {
          throw new Error(data.mensaje || 'Error en la búsqueda');
        }
        procesarRespuesta(data);
      } catch (error) {
        console.error('Error al buscar DNI:', error);
        mostrarMensaje(error.message || 'Error al conectar con el servidor', 'error');
      } finally {
        searchBtn.disabled = false;
        searchBtn.classList.remove('dni-loading');
        searchBtn.innerHTML = originalHTML;
      }
    };

    searchBtn.addEventListener('click', buscarDni);
    dniInput.addEventListener('keypress', (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        buscarDni();
      }
    });
  }

  // VALIDACIÓN EN TIEMPO REAL
  function initLiveValidation() {
    const form = $('.of-form');
    if (!form) return;
    const inputs = $$('.of-input, .of-select', form);
    inputs.forEach(input => {
      input.addEventListener('blur', () => {
        if (input.hasAttribute('required') && !input.value.trim()) {
          input.classList.add('of-input--error');
        } else {
          input.classList.remove('of-input--error');
        }
      });
      input.addEventListener('input', () => {
        if (input.classList.contains('of-input--error') && input.value.trim()) {
          input.classList.remove('of-input--error');
        }
      });
    });
  }

  // INICIALIZACIÓN GLOBAL
  function init() {
    initFormToggle();
    initPhoneMask();
    initTooltips();
    initDniSearch();
    initLiveValidation();
    console.log('✅ ownerForm.js inicializado correctamente');
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
