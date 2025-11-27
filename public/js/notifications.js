/**
 * Notification Manager
 * Maneja notificaciones en tiempo real con Laravel Echo y Pusher
 * 
 * @requires Echo (Laravel Echo)
 * @requires Pusher
 * @requires Bootstrap Toast
 */

class NotificationManager {
    constructor() {
        this.config = this.getConfig();
        this.initializeEcho();
        this.setupEventListeners();
    }

    /**
     * Obtiene configuración desde meta tags
     */
    getConfig() {
        return {
            pusherKey: document.querySelector('meta[name="pusher-key"]')?.content,
            pusherCluster: document.querySelector('meta[name="pusher-cluster"]')?.content,
            userRole: document.querySelector('meta[name="user-role"]')?.content,
            userId: document.querySelector('meta[name="user-id"]')?.content
        };
    }

    /**
     * Inicializa Laravel Echo con Pusher
     */
    initializeEcho() {
        // Verificar que Echo esté disponible
        if (typeof Echo === 'undefined') {
            console.warn('Laravel Echo no está disponible. Las notificaciones en tiempo real no funcionarán.');
            return;
        }

        if (!this.config.pusherKey || !this.config.pusherCluster) {
            console.warn('Pusher configuration not found in meta tags');
            return;
        }

        try {
            window.Echo = new Echo({
                broadcaster: 'pusher',
                key: this.config.pusherKey,
                cluster: this.config.pusherCluster,
                forceTLS: true
            });

            console.log('Laravel Echo initialized successfully');
        } catch (error) {
            console.error('Error al inicializar Echo:', error);
        }
    }

    setupEventListeners() {
        if (this.isAdmin()) {
            this.listenToPetCreated();
        }
    }

    /**
     * Verifica si el usuario es admin
     */
    isAdmin() {
        return this.config.userRole === 'admin';
    }

    /**
     * Escucha eventos de mascotas creadas (solo admin)
     */
    listenToPetCreated() {
        if (!window.Echo) {
            console.warn('Echo not initialized, skipping pet.created listener');
            return;
        }

        window.Echo.channel('pets')
            .listen('.pet.created', (data) => {
                console.log('Nueva mascota registrada:', data);

                this.showNotification(data.message, 'success');
                this.updateNotificationBadge();
                this.updateNotificationDropdown(data);
            });
    }

    /**
     * Muestra notificación toast
     * @param {string} message - Mensaje a mostrar
     * @param {string} type - Tipo: 'success', 'info', 'warning', 'danger'
     */
    showNotification(message, type = 'info') {
        const bgClass = this.getBackgroundClass(type);

        const toastHtml = `
            <div class="toast align-items-center text-white ${bgClass} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-bell me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        `;

        const container = this.getOrCreateToastContainer();
        const toastElement = document.createElement('div');
        toastElement.innerHTML = toastHtml;
        container.appendChild(toastElement.firstElementChild);

        // Inicializar Bootstrap Toast
        const toast = new bootstrap.Toast(container.lastElementChild);
        toast.show();

        // Auto-remover después de 5 segundos
        setTimeout(() => {
            container.lastElementChild?.remove();
        }, 5000);
    }

    /**
     * Obtiene clase de background según tipo
     */
    getBackgroundClass(type) {
        const classes = {
            'success': 'bg-success',
            'info': 'bg-info',
            'warning': 'bg-warning',
            'danger': 'bg-danger'
        };
        return classes[type] || 'bg-info';
    }

    /**
     * Obtiene o crea el contenedor de toasts
     */
    getOrCreateToastContainer() {
        let container = document.getElementById('toast-container');

        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'toast-container position-fixed top-0 end-0 p-3';
            container.style.zIndex = '1050';
            document.body.appendChild(container);
        }

        return container;
    }

    /**
     * Actualiza el badge de notificaciones
     */
    updateNotificationBadge() {
        const badge = document.querySelector('.badge-danger');
        if (badge) {
            const currentCount = parseInt(badge.textContent) || 0;
            badge.textContent = currentCount + 1;
            badge.style.display = 'inline';
        }
    }

    /**
     * Actualiza el dropdown de notificaciones con nueva notificación
     * @param {object} data - Datos de la notificación
     */
    updateNotificationDropdown(data) {
        const dropdown = document.querySelector('.dropdown-list');
        if (!dropdown) return;

        // Remover mensaje de "Sin notificaciones"
        const emptyMessage = dropdown.querySelector('.dropdown-item.text-muted');
        if (emptyMessage) {
            emptyMessage.remove();
        }

        // Crear nueva notificación
        const newNotification = this.createNotificationElement(data);

        // Insertar al inicio (después del header)
        dropdown.insertBefore(newNotification, dropdown.children[1]);
    }

    /**
     * Crea elemento HTML de notificación
     * @param {object} data - Datos de la notificación
     */
    createNotificationElement(data) {
        const element = document.createElement('a');
        element.className = 'dropdown-item d-flex align-items-center py-2';
        element.href = '#';
        element.style.background = '#d4edda';
        element.innerHTML = `
            <div class="mr-2">
                <i class="fas fa-paw fa-2x text-primary"></i>
            </div>
            <div>
                <div class="font-weight-bold small text-truncate">Nueva mascota</div>
                <div class="text-truncate">${data.message}</div>
                <span class="text-xs text-muted">Ahora</span>
            </div>
        `;
        return element;
    }

    /**
     * Actualiza dropdown completo via AJAX
     * Recarga todas las notificaciones desde el servidor
     */
    async updateNotificationsDropdown() {
        try {
            const response = await fetch('/notifications');
            const html = await response.text();

            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newNotifications = doc.querySelector('.dropdown-list');
            const currentDropdown = document.querySelector('#alertsDropdown + .dropdown-list');

            if (currentDropdown && newNotifications) {
                currentDropdown.innerHTML = newNotifications.innerHTML;
            }

            // Actualizar contador
            this.updateBadgeFromServer(doc);

        } catch (error) {
            console.error('Error updating notifications:', error);
        }
    }

    /**
     * Actualiza badge desde respuesta del servidor
     * @param {Document} doc - Documento parseado
     */
    updateBadgeFromServer(doc) {
        const badge = document.querySelector('.badge-danger');
        const unreadItems = doc.querySelectorAll('.dropdown-item[style*="background:#d4edda"]');
        const newCount = unreadItems.length;

        if (badge) {
            badge.textContent = newCount;
            badge.style.display = newCount > 0 ? 'inline' : 'none';
        }
    }
}

// Auto-inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
    window.notificationManager = new NotificationManager();
});

// Exportar para uso global
window.NotificationManager = NotificationManager;
