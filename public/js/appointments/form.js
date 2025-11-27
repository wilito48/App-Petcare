// public/js/appointments/form.js
(function () {
  // --- WORKAROUND: Forzar estilos del selector de dueño ---
  // Nota: Esto es un workaround temporal para un bug de estilos globales
  // que sobrescriben los estilos del select de owner_id
  function initOwnerSelectStyles() {
    const ownerSelect = document.getElementById('owner_id');
    if (ownerSelect) {
      ownerSelect.style.backgroundColor = '#ffffff';
      ownerSelect.style.color = '#2a2f45';

      const options = ownerSelect.querySelectorAll('option');
      options.forEach(option => {
        option.style.backgroundColor = '#ffffff';
        option.style.color = '#2a2f45';
      });
    }
  }

  const btn = document.getElementById('btnVerSlots');
  if (!btn) return;

  const vetSel = document.getElementById('vet_id');
  const tipoSel = document.getElementById('tipo');
  const diaInput = document.getElementById('dia_slots');

  const inicioInput = document.getElementById('inicio');
  const finInput = document.getElementById('fin');

  const slotsModal = document.getElementById('slotsModal');
  const slotsContainer = document.getElementById('slotsContainer');
  const slotsPlaceholder = document.getElementById('slotsPlaceholder');

  // --- FILTRO DE MASCOTAS POR OWNER ---
  const ownerSel = document.getElementById('owner_id');
  const petSel = document.getElementById('pet_id');

  if (ownerSel && petSel) {
    // Guardar todas las opciones de mascotas
    const allPetOptions = Array.from(petSel.querySelectorAll('option'));

    ownerSel.addEventListener('change', function () {
      const selectedOwnerId = this.value;

      // Limpiar select de mascotas
      petSel.innerHTML = '<option value="">Seleccione una mascota...</option>';

      if (!selectedOwnerId) {
        // Si no hay owner seleccionado, mostrar todas
        allPetOptions.forEach(opt => {
          if (opt.value !== '') {
            petSel.appendChild(opt.cloneNode(true));
          }
        });
        return;
      }

      // Filtrar y mostrar solo mascotas del owner seleccionado
      allPetOptions.forEach(opt => {
        if (opt.value !== '' && opt.dataset.ownerId === selectedOwnerId) {
          petSel.appendChild(opt.cloneNode(true));
        }
      });

      // Si no hay mascotas para este owner
      if (petSel.options.length === 1) {
        const noOption = document.createElement('option');
        noOption.value = '';
        noOption.textContent = 'Este dueño no tiene mascotas registradas';
        noOption.disabled = true;
        petSel.appendChild(noOption);
      }
    });
  }

  // --- helpers ---
  const pad = (n) => (n < 10 ? '0' + n : '' + n);

  function fmtLocal(dtIso) {
    // ISO -> 'YYYY-MM-DDTHH:MM' (para <input type="datetime-local">)
    const d = new Date(dtIso);
    const yyyy = d.getFullYear();
    const mm = pad(d.getMonth() + 1);
    const dd = pad(d.getDate());
    const hh = pad(d.getHours());
    const mi = pad(d.getMinutes());
    return `${yyyy}-${mm}-${dd}T${hh}:${mi}`;
  }

  function getDurByTipo(tipo) {
    switch (tipo) {
      case 'cirugia': return 90;
      case 'emergencia': return 45;
      default: return 30;
    }
  }

  function toggleBtn() {
    const hasVet = !!(vetSel ? vetSel.value : (document.querySelector('input[name="vet_id"]')?.value || ''));
    const hasTipo = !!(tipoSel?.value || '');
    const hasDia = !!(diaInput?.value || '');
    btn.disabled = !(hasVet && hasTipo && hasDia);
  }

  function paintSlots(list) {
    slotsContainer.innerHTML = '';
    if (!list || !list.length) {
      slotsContainer.innerHTML = `
        <div class="w-100 text-center text-muted py-3">
          No hay horarios disponibles para los filtros seleccionados.
        </div>`;
      return;
    }

    list.forEach(s => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'btn btn-outline-primary m-1';
      b.setAttribute('aria-label', 'Elegir horario');

      const ini = new Date(s.inicio);
      const fin = new Date(s.fin);
      const label = `${pad(ini.getHours())}:${pad(ini.getMinutes())} - ${pad(fin.getHours())}:${pad(fin.getMinutes())}`;

      b.textContent = label;
      b.addEventListener('click', () => {
        inicioInput.value = fmtLocal(s.inicio);
        finInput.value = fmtLocal(s.fin);
        // Cerrar modal (Bootstrap con jQuery si está, fallback si no)
        if (window.$ && typeof window.$.fn.modal === 'function') {
          $('#slotsModal').modal('hide');
        } else if (slotsModal) {
          slotsModal.classList.remove('show');
          slotsModal.setAttribute('aria-hidden', 'true');
          slotsModal.style.display = 'none';
          document.body.classList.remove('modal-open');
          const backdrop = document.querySelector('.modal-backdrop');
          if (backdrop) backdrop.remove();
        }
        // dar focus al botón Agendar (mejora UX)
        const submitBtn = document.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.focus();
      });

      slotsContainer.appendChild(b);
    });
  }

  // --- listeners básicos para habilitar/deshabilitar el botón ---
  vetSel?.addEventListener('change', toggleBtn);
  tipoSel?.addEventListener('change', toggleBtn);
  diaInput?.addEventListener('input', toggleBtn);
  toggleBtn();

  // --- si cambia inicio o tipo, auto-ajustar fin según duración ---
  function recalcFinByTipo() {
    const iniVal = inicioInput?.value;
    const tipo = tipoSel?.value || '';
    if (!iniVal || !tipo) return;

    const d = new Date(iniVal);
    if (isNaN(d.getTime())) return;

    const dur = getDurByTipo(tipo);
    const fin = new Date(d.getTime() + dur * 60000);
    finInput.value = `${fin.getFullYear()}-${pad(fin.getMonth() + 1)}-${pad(fin.getDate())}T${pad(fin.getHours())}:${pad(fin.getMinutes())}`;
  }
  tipoSel?.addEventListener('change', recalcFinByTipo);
  inicioInput?.addEventListener('change', recalcFinByTipo);

  // --- click: cargar slots ---
  btn.addEventListener('click', async () => {
    const vetId = vetSel ? vetSel.value : (document.querySelector('input[name="vet_id"]')?.value || '');
    const tipo = tipoSel?.value || '';
    const fecha = diaInput?.value || '';

    if (!vetId) { alert('Seleccione un veterinario.'); return; }
    if (!tipo) { alert('Seleccione el tipo de cita.'); return; }
    if (!fecha) { alert('Seleccione un día.'); return; }

    // Construye URL según tu web.php: /vets/{vet}/slots?fecha=YYYY-MM-DD&tipo=...
    const base = btn.getAttribute('data-base-url'); // url('/vets')
    const url = `${base}/${encodeURIComponent(vetId)}/slots?fecha=${encodeURIComponent(fecha)}&tipo=${encodeURIComponent(tipo)}`;

    // Limpiar contenedor y mostrar modal
    if (slotsPlaceholder) slotsPlaceholder.remove();
    slotsContainer.innerHTML = `
      <div class="w-100 text-center text-muted py-3">
        Cargando horarios disponibles…
      </div>`;

    if (window.$ && typeof window.$.fn.modal === 'function') {
      $('#slotsModal').modal('show');
    } else if (slotsModal) {
      // Fallback simple si no hay jQuery/Bootstrap JS
      slotsModal.style.display = 'block';
      slotsModal.classList.add('show');
      slotsModal.removeAttribute('aria-hidden');
      const bd = document.createElement('div');
      bd.className = 'modal-backdrop fade show';
      document.body.appendChild(bd);
      document.body.classList.add('modal-open');
    }

    try {
      const resp = await fetch(url, { headers: { 'Accept': 'application/json' } });
      if (!resp.ok) throw new Error('No se pudo obtener los horarios.');
      const data = await resp.json();
      paintSlots(data);
    } catch (e) {
      slotsContainer.innerHTML = `
        <div class="w-100 text-center text-danger py-3">
          Ocurrió un error al cargar los horarios.
        </div>`;
    }
  });

  // --- Inicializar estilos del selector de dueño ---
  document.addEventListener('DOMContentLoaded', initOwnerSelectStyles);
})();
