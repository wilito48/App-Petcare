/**
 * Gestión del Carrito de Compras - DrPet
 * Maneja agregar, actualizar, eliminar productos del carrito
 */

// Configuración
const CART_API = {
    items: '/carrito/items',
    add: '/carrito/agregar',
    update: '/carrito/actualizar',
    remove: '/carrito/eliminar',
    clear: '/carrito/vaciar'
};

// Obtener token CSRF
function getCSRFToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
}

// Actualizar contador del carrito en navbar
function updateCartBadge(count) {
    const badge = document.getElementById('cart-badge');
    if (badge) {
        badge.textContent = count || 0;
        badge.style.display = count > 0 ? 'inline-block' : 'none';
    }
}

// Agregar producto al carrito
document.querySelectorAll('.btn-add-to-cart').forEach(btn => {
    btn.addEventListener('click', async function () {
        const productId = this.dataset.productId;
        const productName = this.dataset.productName;
        const originalText = this.innerHTML;

        // Deshabilitar botón
        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Agregando...';

        try {
            const response = await fetch(CART_API.add, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCSRFToken()
                },
                body: JSON.stringify({
                    product_id: productId,
                    cantidad: 1
                })
            });

            const data = await response.json();

            if (data.success) {
                // Mostrar mensaje de éxito
                showToast('success', `${productName} agregado al carrito`);
                updateCartBadge(data.cart_count);

                // Cambiar botón temporalmente
                this.innerHTML = '<i class="fas fa-check"></i> Agregado';
                this.classList.remove('btn-primary');
                this.classList.add('btn-success');

                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.classList.remove('btn-success');
                    this.classList.add('btn-primary');
                    this.disabled = false;
                }, 2000);
            } else {
                throw new Error(data.message || 'Error al agregar al carrito');
            }
        } catch (error) {
            showToast('error', error.message);
            this.innerHTML = originalText;
            this.disabled = false;
        }
    });
});

// Cargar items del carrito (para página de carrito)
async function loadCart() {
    const container = document.getElementById('cart-items-container');
    if (!container) return;

    try {
        const response = await fetch(CART_API.items);

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();

        if (data.items.length === 0) {
            container.innerHTML = document.getElementById('empty-cart-template').innerHTML;
            document.getElementById('checkout-btn').disabled = true;
            updateCartSummary(0, 0, 0);
        } else {
            renderCartItems(data.items);
            const subtotal = data.total;
            const tax = subtotal * 0.18;
            const total = subtotal + tax;
            updateCartSummary(subtotal, tax, total);
            document.getElementById('checkout-btn').disabled = false;
        }

        updateCartBadge(data.items.length);
    } catch (error) {
        console.error('Error al cargar carrito:', error);
        container.innerHTML = `<div class="alert alert-danger">
            <strong>Error al cargar el carrito</strong><br>
            ${error.message}<br>
            <small>Revisa la consola del navegador (F12) para más detalles.</small>
        </div>`;
    }
}

// Renderizar items del carrito
function renderCartItems(items) {
    const container = document.getElementById('cart-items-container');
    const template = document.getElementById('cart-item-template');

    container.innerHTML = '';

    items.forEach(item => {
        const clone = template.content.cloneNode(true);

        // Imagen
        const img = clone.querySelector('.item-image');
        img.src = item.foto ? `/storage/${item.foto}` : '/img/no-image.png';
        img.alt = item.nombre;

        // Datos
        clone.querySelector('.item-name').textContent = item.nombre;

        const priceContainer = clone.querySelector('.item-price-container');
        if (item.tiene_descuento) {
            priceContainer.innerHTML = `
                <span class="text-muted small" style="text-decoration: line-through;">S/ ${item.precio_original.toFixed(2)}</span>
                <span class="text-danger font-weight-bold ml-2">S/ ${item.precio.toFixed(2)}</span>
                <span class="badge badge-danger ml-1">-${parseFloat(item.descuento_pct)}%</span>
            `;
        } else {
            priceContainer.innerHTML = `<span class="text-muted small">S/ ${item.precio.toFixed(2)} c/u</span>`;
        }

        clone.querySelector('.item-quantity').value = item.cantidad;
        clone.querySelector('.item-subtotal').textContent = `S/ ${item.subtotal.toFixed(2)}`;

        // Botones
        const decreaseBtn = clone.querySelector('.btn-decrease');
        const increaseBtn = clone.querySelector('.btn-increase');
        const removeBtn = clone.querySelector('.btn-remove');

        decreaseBtn.addEventListener('click', () => updateQuantity(item.product_id, item.cantidad - 1));
        increaseBtn.addEventListener('click', () => updateQuantity(item.product_id, item.cantidad + 1));
        removeBtn.addEventListener('click', () => removeItem(item.product_id));

        container.appendChild(clone);
    });
}

// Actualizar cantidad
async function updateQuantity(productId, newQuantity) {
    if (newQuantity < 1) return;

    try {
        const response = await fetch(CART_API.update, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCSRFToken()
            },
            body: JSON.stringify({
                product_id: productId,
                cantidad: newQuantity
            })
        });

        const data = await response.json();

        if (data.success) {
            loadCart(); // Recargar carrito
        } else {
            showToast('error', data.message);
        }
    } catch (error) {
        showToast('error', 'Error al actualizar cantidad');
    }
}

// Eliminar item
async function removeItem(productId) {
    if (!confirm('¿Eliminar este producto del carrito?')) return;

    try {
        const response = await fetch(CART_API.remove, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCSRFToken()
            },
            body: JSON.stringify({
                product_id: productId
            })
        });

        const data = await response.json();

        if (data.success) {
            showToast('success', 'Producto eliminado');
            loadCart();
        }
    } catch (error) {
        showToast('error', 'Error al eliminar producto');
    }
}

// Vaciar carrito
const clearCartBtn = document.getElementById('clear-cart-btn');
if (clearCartBtn) {
    clearCartBtn.addEventListener('click', async function () {
        if (!confirm('¿Vaciar todo el carrito?')) return;

        try {
            const response = await fetch(CART_API.clear, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': getCSRFToken()
                }
            });

            const data = await response.json();

            if (data.success) {
                showToast('success', 'Carrito vaciado');
                loadCart();
            }
        } catch (error) {
            showToast('error', 'Error al vaciar carrito');
        }
    });
}

// Actualizar resumen
function updateCartSummary(subtotal, tax, total) {
    document.getElementById('cart-subtotal').textContent = `S/ ${subtotal.toFixed(2)}`;
    document.getElementById('cart-tax').textContent = `S/ ${tax.toFixed(2)}`;
    document.getElementById('cart-total').textContent = `S/ ${total.toFixed(2)}`;
}

// Mostrar notificación toast
function showToast(type, message) {
    // Si tienes una librería de toasts (ej: toastr), úsala aquí
    // Por ahora, usamos alert simple
    if (type === 'success') {
        alert('✓ ' + message);
    } else {
        alert('✗ ' + message);
    }
}

// Inicializar al cargar la página
document.addEventListener('DOMContentLoaded', function () {
    // Actualizar badge del carrito en todas las páginas
    fetch(CART_API.items)
        .then(res => res.json())
        .then(data => updateCartBadge(data.items.length))
        .catch(() => { });
});
