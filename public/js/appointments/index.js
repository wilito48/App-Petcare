(function () {
  'use strict';

  // === Utilidades ===
  function getCsrf() {
    const m = document.querySelector('meta[name="csrf-token"]');
    return m ? m.getAttribute('content') : '';
  }

  function toCSV(rows) {
    return rows.map(r =>
      r.map(v => {
        const s = String(v ?? '');
        const needQuotes = /[",;\n]/.test(s);
        const esc = s.replace(/"/g, '""');
        return needQuotes ? `"${esc}"` : esc;
      }).join(',')
    ).join('\n');
  }

  function downloadText(filename, text) {
    const blob = new Blob(['\uFEFF' + text], { type: 'text/csv;charset=utf-8;' });
    const a = document.createElement('a');
    const url = URL.createObjectURL(blob);
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    setTimeout(() => {
      document.body.removeChild(a);
      URL.revokeObjectURL(url);
    }, 0);
  }

  function setRowEstado(rowEl, estado) {
    const td = rowEl.querySelector('.cell-estado');
    if (!td) return;

    const map = {
      'PENDIENTE': 'warning',
      'CONFIRMADA': 'info',
      'EN_CONSULTA': 'primary',
      'COMPLETADA': 'success',
      'CANCELADA_ADMIN': 'secondary',
      'CANCELADA_VET': 'secondary',
      'CANCELADA_CLIENTE': 'secondary',
      'NO_SHOW': 'dark'
    };

    const badge = map[estado] || 'light';
    const label = estado.toLowerCase().replace(/_/g, ' ');
    td.innerHTML = `<span class="badge badge-${badge} badge-pill">${label}</span>`;
  }

  function showToast(message, type = 'success') {
    const toast = $(`
      <div class="alert alert-${type} alert-dismissible fade show shadow-sm position-fixed" 
           style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" 
           role="alert">
        <div class="d-flex align-items-center">
          <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} fa-lg mr-2"></i>
          <span>${message}</span>
        </div>
        <button type="button" class="close" data-dismiss="alert">
          <span>&times;</span>
        </button>
      </div>
    `);

    $('body').append(toast);
    setTimeout(() => toast.alert('close'), 4000);
  }

  function disableForm(form, disabled) {
    const btn = form.querySelector('button[type="submit"]');
    if (!btn) return;

    if (disabled) {
      if (!btn.getAttribute('data-original-html')) {
        btn.setAttribute('data-original-html', btn.innerHTML);
      }
      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm mr-1"></span>Procesando...';
    } else {
      btn.disabled = false;
      const original = btn.getAttribute('data-original-html');
      if (original) btn.innerHTML = original;
    }
  }

  // === Exportar CSV ===
  const btnExport = document.getElementById('btnExportCsv');
  if (btnExport) {
    btnExport.addEventListener('click', function () {
      const table = document.getElementById('citas-table');
      if (!table) return;

      const headers = [];
      table.querySelectorAll('thead th').forEach(th => {
        headers.push(th.textContent.trim());
      });

      const rows = [headers.filter(h => h !== 'Acciones')];

      table.querySelectorAll('tbody tr:not(:has(td[colspan]))').forEach(tr => {
        const cols = [];
        const tds = tr.querySelectorAll('td');
        for (let i = 0; i < tds.length - 1; i++) {
          cols.push(tds[i].innerText.trim().replace(/\s+/g, ' '));
        }
        if (cols.length > 0) rows.push(cols);
      });

      const csv = toCSV(rows);
      const d = new Date();
      const pad = n => (n < 10 ? '0' + n : '' + n);
      const fname = `citas_${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}_${pad(d.getHours())}${pad(d.getMinutes())}.csv`;
      downloadText(fname, csv);

      showToast('CSV exportado correctamente', 'success');
    });
  }

  // === Acciones AJAX ===
  function bindAjaxForms() {
    document.querySelectorAll('form.js-ajax').forEach(form => {
      if (form.__bound) return;
      form.__bound = true;

      form.addEventListener('submit', async (ev) => {
        ev.preventDefault();

        const isCancel = form.classList.contains('js-ajax-cancel');
        const isConfirm = form.classList.contains('js-ajax-confirm');
        const id = form.getAttribute('data-id');
        const row = document.getElementById(`row-${id}`);

        if (isCancel) {
          const ok = confirm('¿Está seguro de que desea cancelar esta cita?');
          if (!ok) return;
        }

        if (isConfirm) {
          const ok = confirm('¿Desea confirmar esta cita?');
          if (!ok) return;
        }

        const url = form.getAttribute('action');
        const token = getCsrf();

        disableForm(form, true);

        try {
          const resp = await fetch(url, {
            method: 'POST',
            headers: {
              'X-Requested-With': 'XMLHttpRequest',
              'X-CSRF-TOKEN': token,
              'Accept': 'application/json'
            },
            credentials: 'same-origin'
          });

          if (!resp.ok) {
            location.reload();
            return;
          }

          const ct = resp.headers.get('Content-Type') || '';
          if (!ct.includes('application/json')) {
            location.reload();
            return;
          }

          const data = await resp.json();

          if (data && data.ok) {
            if (row && data.estado) {
              setRowEstado(row, data.estado);

              const actions = row.querySelector('.cell-actions');
              if (actions) {
                const ver = actions.querySelector('a.btn-info');
                actions.innerHTML = '';
                if (ver) {
                  actions.innerHTML = '<div class="btn-group btn-group-sm"></div>';
                  actions.querySelector('.btn-group').appendChild(ver);
                }
              }

              const message = isCancel ? 'Cita cancelada exitosamente' : 'Cita confirmada exitosamente';
              showToast(message, 'success');
            } else {
              location.reload();
            }
          } else {
            location.reload();
          }
        } catch (e) {
          console.error(e);
          showToast('Ocurrió un error al procesar la solicitud', 'danger');
          setTimeout(() => location.reload(), 2000);
        } finally {
          disableForm(form, false);
        }
      });
    });
  }

  // === Inicialización ===
  document.addEventListener('DOMContentLoaded', function () {
    // DataTables decorativo
    if (window.jQuery && $.fn.DataTable) {
      $('#citas-table').DataTable({
        paging: false,
        searching: false,
        info: false,
        ordering: false,
        language: {
          emptyTable: "No hay datos disponibles"
        }
      });
    }

    bindAjaxForms();

    // Auto-dismiss alerts
    setTimeout(() => {
      $('.alert').fadeOut('slow');
    }, 5000);

    // Activar tooltips de Bootstrap
    if (window.jQuery && $.fn.tooltip) {
      $('[data-toggle="tooltip"]').tooltip();
    }
  });
})();
