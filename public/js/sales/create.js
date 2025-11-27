// Sales Create - Shopping Cart Management
(function () {
  const items = [];
  const tbody = document.querySelector('#itemsTable tbody');
  const hidden = document.querySelector('#itemsHidden');

  function currency(n) { return 'S/ ' + n.toFixed(2); }

  function recalc() {
    let subtotal = 0, impuestos = 0, total = 0;
    tbody.innerHTML = '';
    hidden.innerHTML = '';

    if (items.length === 0) {
      tbody.innerHTML = `
        <tr class="text-center text-muted">
          <td colspan="7" class="py-4">
            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
            <small>No hay productos agregados</small>
          </td>
        </tr>
      `;
    }

    items.forEach((it, idx) => {
      const lineSub = it.precio * it.cantidad;
      const lineTax = (lineSub * (it.impuesto / 100));
      const lineTot = lineSub + lineTax;

      subtotal += lineSub;
      impuestos += lineTax;
      total += lineTot;

      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="align-middle">${it.nombre}</td>
        <td class="align-middle text-center">
          <input type="number" class="form-control form-control-sm text-center qty-edit" data-idx="${idx}" value="${it.cantidad}" min="1" style="max-width:70px; display: inline-block;">
        </td>
        <td class="align-middle text-right">${currency(it.precio)}</td>
        <td class="align-middle text-center"><span class="badge badge-info">${it.impuesto}%</span></td>
        <td class="align-middle text-right text-muted">${currency(lineTax)}</td>
        <td class="align-middle text-right font-weight-bold">${currency(lineTot)}</td>
        <td class="align-middle text-center">
          <button type="button" class="btn btn-sm btn-danger" data-idx="${idx}" title="Eliminar">
            <i class="fas fa-trash-alt"></i>
          </button>
        </td>
      `;
      tbody.appendChild(tr);

      hidden.insertAdjacentHTML('beforeend', `
        <input type="hidden" name="items[${idx}][product_id]" value="${it.id}">
        <input type="hidden" name="items[${idx}][cantidad]" value="${it.cantidad}">
      `);
    });

    document.querySelector('#subtotalSpan').textContent = currency(subtotal);
    document.querySelector('#impuestosSpan').textContent = currency(impuestos);
    document.querySelector('#totalSpan').textContent = currency(total);
  }

  document.querySelector('#addItemBtn').addEventListener('click', () => {
    const sel = document.querySelector('#productSelect');
    const pid = sel.value;
    const qty = parseInt(document.querySelector('#qtyInput').value || '1', 10);

    if (!pid) return alert('Seleccione un producto');
    if (qty < 1) return alert('Cantidad inválida');

    const opt = sel.options[sel.selectedIndex];
    const stock = parseInt(opt.dataset.stock, 10);
    if (qty > stock) return alert('Stock insuficiente. Disponible: ' + stock);

    const existing = items.find(i => i.id === pid);
    if (existing) {
      existing.cantidad += qty;
    } else {
      items.push({
        id: pid,
        nombre: opt.dataset.nombre,
        unidad: opt.dataset.unidad,
        precio: parseFloat(opt.dataset.precio),
        impuesto: parseFloat(opt.dataset.impuesto),
        cantidad: qty
      });
    }

    recalc();
    document.querySelector('#qtyInput').value = 1;
    sel.selectedIndex = 0;
  });

  tbody.addEventListener('click', e => {
    if (e.target.closest('button[data-idx]')) {
      const idx = parseInt(e.target.closest('button').dataset.idx, 10);
      items.splice(idx, 1);
      recalc();
    }
  });

  tbody.addEventListener('change', e => {
    const input = e.target.closest('.qty-edit');
    if (!input) return;
    const idx = parseInt(input.dataset.idx, 10);
    const val = parseInt(input.value, 10);
    if (val > 0) {
      items[idx].cantidad = val;
      recalc();
    } else {
      alert('Cantidad inválida');
      input.value = items[idx].cantidad;
    }
  });

  recalc();

  // Autocompletar datos del cliente al seleccionar Owner
  const ownerSelect = document.querySelector('#ownerSelect');
  const clienteNombreInput = document.querySelector('input[name="cliente_nombre"]');
  const clienteDocInput = document.querySelector('input[name="cliente_doc"]');

  if (ownerSelect && clienteNombreInput && clienteDocInput) {
    ownerSelect.addEventListener('change', function () {
      const selectedOption = this.options[this.selectedIndex];

      if (this.value) {
        // Autocompletar con datos del owner
        const nombre = selectedOption.dataset.nombre || '';
        const dni = selectedOption.dataset.dni || '';

        clienteNombreInput.value = nombre;
        clienteDocInput.value = dni;
      } else {
        // Limpiar campos si se deselecciona
        clienteNombreInput.value = '';
        clienteDocInput.value = '';
      }
    });
  }
})();
