/* myAdoptions.js (con modal Bootstrap, debounce, URL sync y CSV) */
(function () {
  const $ = (sel, ctx = document) => ctx.querySelector(sel);
  const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));

  const grid = $('#cardsGrid');
  if (!grid) return;

  const searchInput  = $('#searchInput');
  const statusFilter = $('#statusFilter');
  const sortSelect   = $('#sortSelect');
  const matchCountEl = $('#matchCount');
  const emptyState   = $('#emptyState');

  let cards = $$('.adoption-col', grid);

  // --- utils
  const norm = s => (s || '').toString().trim().toLowerCase();
  const parseDate = v => {
    const t = Date.parse(v);
    return isNaN(t) ? 0 : t;
  };
  const debounce = (fn, wait = 250) => {
    let t;
    return (...args) => {
      clearTimeout(t);
      t = setTimeout(() => fn.apply(null, args), wait);
    };
  };

  // --- Estado para modal de cancelación
  let cancelCtx = null; // { endpoint, col, btn, nombre }

  function openCancelModal(ctx) {
    cancelCtx = ctx;
    const text = document.getElementById('confirmCancelText');
    if (text) text.textContent = `¿Cancelar definitivamente ${ctx.nombre}? Esta acción no se puede deshacer.`;
    // Mostrar modal (Bootstrap 4 con jQuery del layout)
    $('#confirmCancelModal').modal('show');
  }

  function closeCancelModal() {
    $('#confirmCancelModal').modal('hide');
    const confirmBtn = document.getElementById('confirmCancelBtn');
    if (confirmBtn) {
      confirmBtn.disabled = false;
      confirmBtn.querySelector('.spinner-border')?.classList.add('d-none');
      confirmBtn.querySelector('.btn-text')?.classList.remove('d-none');
    }
  }

  // URL <-> Controles
  function readParamsIntoControls() {
    const p = new URLSearchParams(location.search);
    if (searchInput && p.has('q'))        searchInput.value = p.get('q');
    if (statusFilter && p.has('estado'))  statusFilter.value = p.get('estado');
    if (sortSelect && p.has('orden'))     sortSelect.value = p.get('orden');
  }
  function writeControlsIntoURL() {
    const p = new URLSearchParams(location.search);
    const q  = searchInput?.value || '';
    const st = statusFilter?.value || '';
    const so = sortSelect?.value || 'fecha_desc';

    q ? p.set('q', q) : p.delete('q');
    st ? p.set('estado', st) : p.delete('estado');
    so ? p.set('orden', so) : p.delete('orden');

    const url = `${location.pathname}?${p.toString()}`;
    history.replaceState(null, '', url);
  }

  // filtros
  function matchesQuery(card, query) {
    if (!query) return true;
    const n = card.dataset.nombre || '';
    const r = card.dataset.raza || '';
    const e = card.dataset.especie || '';
    return n.includes(query) || r.includes(query) || e.includes(query);
  }
  function matchesEstado(card, estado) {
    if (!estado) return true;
    return (card.dataset.estado || '') === estado;
  }
  function sortCards(cardsArr, mode) {
    const arr = [...cardsArr];
    switch (mode) {
      case 'fecha_asc':
        arr.sort((a, b) => parseDate(a.dataset.fecha) - parseDate(b.dataset.fecha));
        break;
      case 'nombre_asc':
        arr.sort((a, b) => (a.dataset.nombre || '').localeCompare(b.dataset.nombre || ''));
        break;
      case 'nombre_desc':
        arr.sort((a, b) => (b.dataset.nombre || '').localeCompare(a.dataset.nombre || ''));
        break;
      case 'fecha_desc':
      default:
        arr.sort((a, b) => parseDate(b.dataset.fecha) - parseDate(a.dataset.fecha));
        break;
    }
    return arr;
  }

  function applyFilters({ skipURLSync = false } = {}) {
    const q = norm(searchInput?.value);
    const st = statusFilter?.value || '';
    const so = sortSelect?.value || 'fecha_desc';

    let visible = [];
    cards.forEach(card => {
      const ok = matchesQuery(card, q) && matchesEstado(card, st);
      card.classList.toggle('d-none', !ok);
      if (ok) visible.push(card);
    });

    const sorted = sortCards(visible, so);
    sorted.forEach(card => grid.appendChild(card));

    if (matchCountEl) matchCountEl.textContent = String(sorted.length);
    if (emptyState) emptyState.classList.toggle('d-none', sorted.length !== 0);

    if (!skipURLSync) writeControlsIntoURL();
  }

  function bindControls() {
    if (searchInput)  searchInput.addEventListener('input', debounce(() => applyFilters(), 250));
    if (statusFilter) statusFilter.addEventListener('change', () => applyFilters());
    if (sortSelect)   sortSelect.addEventListener('change', () => applyFilters());
  }

  // Copiar enlace
  function bindCopyLink() {
    grid.addEventListener('click', async (e) => {
      const btn = e.target.closest('.btn-copy-link');
      if (!btn) return;
      const link = btn.getAttribute('data-link');
      try {
        await navigator.clipboard.writeText(link);
        toast('Enlace copiado');
      } catch {
        const ta = document.createElement('textarea');
        ta.value = link;
        document.body.appendChild(ta);
        ta.select(); document.execCommand('copy'); ta.remove();
        toast('Enlace copiado');
      }
    });
  }

  // Cancelar solicitud (con modal)
  function bindCancel() {
    // 1) Clic en botón "Cancelar" => abre modal
    grid.addEventListener('click', (e) => {
      const btn = e.target.closest('.btn-cancel-adoption');
      if (!btn) return;

      const endpoint = btn.getAttribute('data-endpoint');
      const nombre   = btn.getAttribute('data-nombre') || 'la solicitud';
      if (!endpoint) return;

      const col = btn.closest('.adoption-col');
      openCancelModal({ endpoint, col, btn, nombre });
    });

    // 2) Confirmación desde el modal => DELETE
    const confirmBtn = document.getElementById('confirmCancelBtn');
    if (!confirmBtn) return;

    confirmBtn.addEventListener('click', async () => {
      if (!cancelCtx) return;
      const { endpoint, col, btn } = cancelCtx;

      // UI: spinner en modal
      confirmBtn.disabled = true;
      confirmBtn.querySelector('.spinner-border')?.classList.remove('d-none');
      confirmBtn.querySelector('.btn-text')?.classList.add('d-none');

      // UI: deshabilitar tarjeta
      if (btn) btn.disabled = true;
      if (col) col.classList.add('is-cancelling');

      try {
        const token =
          document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
          window.Laravel?.csrfToken;

        const res = await fetch(endpoint, {
          method: 'DELETE',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
          }
        });

        if (!res.ok) {
          let msg = 'No se pudo cancelar';
          if (res.status === 422) msg = 'Solo se pueden cancelar solicitudes pendientes';
          if (res.status === 403) msg = 'No autorizado para cancelar esta solicitud';
          if (res.status === 419) msg = 'Sesión expirada. Vuelve a iniciar sesión';
          try {
            const data = await res.json();
            if (data?.message) msg = data.message;
          } catch {}
          throw new Error(msg);
        }

        // Éxito: quitar tarjeta + refrescar filtros
        if (col) col.remove();
        cards = $$('.adoption-col', grid);
        applyFilters({ skipURLSync: true });
        toast('Solicitud cancelada');
        closeCancelModal();
        cancelCtx = null;
      } catch (err) {
        console.error(err);
        toast(err?.message || 'No se pudo cancelar', 'danger');
        if (btn) btn.disabled = false;
        if (col) col.classList.remove('is-cancelling');
        closeCancelModal();
      }
    });
  }

  // Mini-toast
  function toast(msg, type = 'success') {
    const containerId = 'mini-toast-container';
    let container = document.getElementById(containerId);
    if (!container) {
      container = document.createElement('div');
      container.id = containerId;
      container.style.position = 'fixed';
      container.style.right = '1rem';
      container.style.bottom = '1rem';
      container.style.zIndex = '1080';
      document.body.appendChild(container);
    }
    const el = document.createElement('div');
    el.className = `alert alert-${type} shadow-sm mb-2 py-2 px-3`;
    el.textContent = msg;
    container.appendChild(el);
    setTimeout(() => el.classList.add('fade'), 10);
    setTimeout(() => el.remove(), 1600);
  }

  // Fade-in imágenes
  function enhanceImages() {
    const imgs = $$('.pet-cover');
    imgs.forEach(img => {
      const markLoaded = () => img.classList.add('is-loaded');
      if (img.complete && img.naturalWidth) {
        markLoaded();
      } else {
        img.addEventListener('load', markLoaded, { once: true });
        img.addEventListener('error', markLoaded, { once: true });
      }
    });
  }

  // Exportar CSV de lo visible
  function exportCSV() {
    const btn = $('#btnExportCSV');
    if (!btn) return;

    btn.addEventListener('click', () => {
      const visibles = $$('.adoption-col:not(.d-none)', grid);
      if (!visibles.length) return;

      const rows = [['Nombre', 'Raza', 'Especie', 'Estado', 'Fecha solicitud', 'URL detalle']];
      visibles.forEach(col => {
        const name  = col.querySelector('.card-title')?.textContent.trim() || '';
        const raza  = col.querySelector('.text-secondary.small')?.textContent.trim() || '';
        const esp   = col.querySelector('.badge-info')?.textContent.trim() || '';
        const est   = (col.dataset.estado || '').trim();    // estado dataset
        const fecha = (col.dataset.fecha || '').trim();     // ISO dataset
        const link  = col.querySelector('.btn-info')?.getAttribute('href') || '';
        rows.push([name, raza, esp, est, fecha, link]);
      });

      const csv = rows.map(r =>
        r.map(v => {
          const s = String(v ?? '');
          return /[",\n]/.test(s) ? `"${s.replace(/"/g, '""')}"` : s;
        }).join(',')
      ).join('\n');

      const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
      const a = document.createElement('a');
      a.href = URL.createObjectURL(blob);
      a.download = 'mis-adopciones-filtradas.csv';
      a.click();
      URL.revokeObjectURL(a.href);
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    readParamsIntoControls();
    bindControls();
    bindCopyLink();
    bindCancel();
    exportCSV();
    enhanceImages();
    applyFilters({ skipURLSync: true }); // respeta lo que vino en la URL
  });
})();
