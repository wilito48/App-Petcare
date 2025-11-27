/*!
 * showPet.js — UX helpers para la vista de ficha de mascota
 * - Tooltips (BS4/BS5)
 * - Auto-dismiss de alertas de éxito
 * - Fallback de imagen avatar
 * - Persistencia de colapsables por mascota
 * - Chevron animado en headers colapsables
 * - Enfoque/scroll al campo "Nuevo nombre" tras éxito/error
 */

(() => {
  // Helpers cortos
  const $  = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

  function getPetId() {
    const root = $('#show-pet-root');
    return root?.dataset?.petId || 'global';
  }

  // -------- UI inicial --------
  function initTooltips(ctx = document) {
    const selector = '[data-toggle="tooltip"], [data-tooltip-modal]';
    // Bootstrap 5
    if (window.bootstrap && bootstrap.Tooltip) {
      $$(selector, ctx).forEach(el => { try { new bootstrap.Tooltip(el); } catch {} });
      return;
    }
    // Bootstrap 4
    if (window.jQuery && typeof jQuery.fn.tooltip === 'function') {
      try { jQuery(selector, ctx).tooltip(); } catch {}
    }
  }

  function autoDismissAlerts(ctx = document) {
    const alert = $('.alert.alert-success', ctx);
    if (!alert) return;
    const close = () => {
      // BS5
      if (window.bootstrap?.Alert) {
        try { bootstrap.Alert.getOrCreateInstance(alert).close(); return; } catch {}
      }
      // BS4
      if (window.jQuery && typeof jQuery.fn.alert === 'function') {
        try { jQuery(alert).alert('close'); return; } catch {}
      }
      // Fallback
      alert.style.transition = 'opacity .25s ease';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 250);
    };
    setTimeout(close, 4000);
  }

  function imageFallback(ctx = document) {
    const def = (window.assetDefaultPet || '/img/PetAvatarDefault.png');
    $$('.pet-avatar-large', ctx).forEach(img => {
      img.addEventListener('error', () => {
        img.onerror = null;
        img.src = def;
      });
    });
  }

  // -------- Colapsables (persistencia + chevron) --------
  function storageKey(id) {
    const petId = getPetId();
    return `showPet:${petId}:collapse:${id}`;
  }

  function rotateChevron(headerEl, open) {
    // Busca el chevron dentro del header (ya existe en tu Blade)
    const chevron = headerEl?.querySelector('.fa-chevron-down');
    if (!chevron) return;
    chevron.style.transition = 'transform .2s ease';
    chevron.style.transform = open ? 'rotate(180deg)' : 'rotate(0deg)';
  }

  function setupCollapses(ctx = document) {
    // Headers con clase .collapse-toggle apuntan a un id via href="#id"
    const headers = $$('.collapse-toggle', ctx);
    headers.forEach(header => {
      const href = header.getAttribute('href') || header.dataset.target;
      if (!href || !href.startsWith('#')) return;
      const target = $(href, ctx);
      if (!target) return;

      const key = storageKey(href.slice(1));

      // Restaura estado guardado
      const saved = localStorage.getItem(key);
      if (saved === 'open') {
        // BS5
        if (window.bootstrap?.Collapse) {
          try { new bootstrap.Collapse(target, { show: true, toggle: true }); } catch {}
        } else if (window.jQuery && typeof jQuery.fn.collapse === 'function') {
          // BS4
          try { jQuery(target).collapse('show'); } catch {}
        } else {
          target.classList.add('show');
          target.style.display = 'block';
        }
        rotateChevron(header, true);
      } else {
        rotateChevron(header, target.classList.contains('show'));
      }

      // Eventos de colapso (BS5/BS4)
      target.addEventListener('shown.bs.collapse', () => {
        localStorage.setItem(key, 'open');
        rotateChevron(header, true);
      });
      target.addEventListener('hidden.bs.collapse', () => {
        localStorage.setItem(key, 'closed');
        rotateChevron(header, false);
      });

      // Click en header → toggle (si no lo maneja BS por data-attrs)
      header.addEventListener('click', (e) => {
        // Si el header ya tiene data-toggle="collapse" no interferimos
        if (header.matches('[data-toggle="collapse"], [data-bs-toggle="collapse"]')) return;
        e.preventDefault();
        if (window.bootstrap?.Collapse) {
          try {
            const inst = bootstrap.Collapse.getOrCreateInstance(target);
            inst.toggle();
            return;
          } catch {}
        }
        if (window.jQuery && typeof jQuery.fn.collapse === 'function') {
          try { jQuery(target).collapse('toggle'); return; } catch {}
        }
        // Fallback
        const isOpen = target.classList.toggle('show');
        target.style.display = isOpen ? 'block' : 'none';
        localStorage.setItem(key, isOpen ? 'open' : 'closed');
        rotateChevron(header, isOpen);
      });
    });
  }

  // -------- Enfoque/scroll al renombrar --------
  function focusRenameIfNeeded(ctx = document) {
    // Si hay un alert de rename_ok o error de nombre, enfocamos el input
    const success = $('.alert.alert-success', ctx);
    const nameErr = $$('.alert.alert-danger', ctx).find(a => /nombre/i.test(a.textContent || '')) || null;
    const input = $('#nombre', ctx); // tu input de "Nuevo nombre" ya usa id="nombre"
    if (!input) return;

    if (success || nameErr) {
      setTimeout(() => {
        try { input.focus(); } catch {}
        input.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }, 80);
    }
  }

  // -------- Bootstrap: enfoque en inputs de modales si los hubiera --------
  document.addEventListener('shown.bs.modal', (e) => {
    const input = e.target.querySelector('input, textarea, select');
    if (input) setTimeout(() => input.focus(), 60);
  });

  // -------- Hidratación --------
  function hydrate(ctx = document) {
    initTooltips(ctx);
    autoDismissAlerts(ctx);
    imageFallback(ctx);
    setupCollapses(ctx);
    focusRenameIfNeeded(ctx);
  }

  // Carga normal
  document.addEventListener('DOMContentLoaded', () => hydrate(document));
  // SPA hooks por si usas Turbo/Livewire
  document.addEventListener('turbo:load', () => hydrate(document));
  document.addEventListener('turbolinks:load', () => hydrate(document));
  document.addEventListener('livewire:navigated', () => hydrate(document));
})();


window.showPetLoaded = () => {
  console.log('ShowPet.js cargado correctamente');
  return true;
};
