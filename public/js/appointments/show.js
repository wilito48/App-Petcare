(function () {
  'use strict';

  function showToast(message, type = 'success') {
    const icon = type === 'success' ? 'check-circle' : (type === 'warning' ? 'exclamation-triangle' : 'times-circle');
    const toast = $(`
      <div class="alert alert-${type} alert-dismissible fade show shadow-sm position-fixed animate__animated animate__fadeInDown"
           style="top: 20px; right: 20px; z-index: 9999; min-width: 280px;" role="alert">
        <div class="d-flex align-items-center">
          <i class="fas fa-${icon} fa-lg mr-2"></i>
          <span>${message}</span>
        </div>
        <button type="button" class="close" data-dismiss="alert">
          <span>&times;</span>
        </button>
      </div>
    `);
    $('body').append(toast);
    setTimeout(() => toast.alert('close'), 3800);
  }

  function disableForm(form, disabled, processingLabel = "Procesando...") {
    const btn = form.querySelector('button[type="submit"]');
    if (!btn) return;
    if (disabled) {
      if (!btn.getAttribute('data-original-html')) {
        btn.setAttribute('data-original-html', btn.innerHTML);
      }
      btn.disabled = true;
      btn.innerHTML = `<span class="spinner-border spinner-border-sm mr-1"></span>${processingLabel}`;
    } else {
      btn.disabled = false;
      const original = btn.getAttribute('data-original-html');
      if (original) btn.innerHTML = original;
    }
  }

  function bindActionForms() {
    document.querySelectorAll('.card-body form').forEach(form => {
      if (form.__boundShowAction) return;
      form.__boundShowAction = true;

      form.addEventListener('submit', async (ev) => {
        ev.preventDefault();

        let confirmText = null;
        let processingLabel = "Procesando...";
        if (form.action.includes('confirmar')) {
          confirmText = '¿Deseas confirmar la cita?';
          processingLabel = "Confirmando...";
        } else if (form.action.includes('cancelar')) {
          confirmText = '¿Seguro que quieres cancelar la cita?';
          processingLabel = "Cancelando...";
        } else if (form.action.includes('checkin')) {
          confirmText = '¿Iniciar consulta para esta cita?';
          processingLabel = "Iniciando...";
        } else if (form.action.includes('finalizar')) {
          confirmText = '¿Finalizar consulta y marcar como completada?';
          processingLabel = "Finalizando...";
        }
        if (confirmText && !window.confirm(confirmText)) return;

        disableForm(form, true, processingLabel);

        try {
          const resp = await fetch(form.action, {
            method: form.method,
            headers: {
              'X-Requested-With': 'XMLHttpRequest',
              'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
              'Accept': 'application/json'
            },
            credentials: 'same-origin'
          });

          if (!resp.ok) {
            showToast('Error en la acción. Recargando…', 'danger');
            setTimeout(() => location.reload(), 1800);
            return;
          }
          const ct = resp.headers.get('Content-Type') || '';
          if (!ct.includes('application/json')) {
            location.reload();
            return;
          }
          const data = await resp.json();
          if (data && data.ok) {
            if (data.redirect) {
              showToast('Acción completada.', 'success');
              setTimeout(() => window.location = data.redirect, 1200);
            } else {
              showToast(data.msg || 'Acción realizada correctamente', 'success');
              setTimeout(() => location.reload(), 1200);
            }
          } else if (data && data.msg) {
            showToast(data.msg, 'warning');
            setTimeout(() => location.reload(), 1800);
          } else {
            location.reload();
          }
        } catch (_e) {
          showToast('Error inesperado. Recargando…', 'danger');
          setTimeout(() => location.reload(), 2000);
        } finally {
          disableForm(form, false, processingLabel);
        }
      });
    });
  }

  function enableTooltips() {
    if (window.jQuery) {
      $('[data-toggle="tooltip"]').tooltip();
    }
  }
  function autoHideAlerts() {
    setTimeout(() => {
      $('.alert').fadeOut('slow');
    }, 4500);
  }

  document.addEventListener('DOMContentLoaded', function () {
    bindActionForms();
    enableTooltips();
    autoHideAlerts();
  });

})();
