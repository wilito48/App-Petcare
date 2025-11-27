/**
 * Pet Delete Modal Handler
 * Maneja la funcionalidad del modal de eliminación de mascotas
 */

class PetDeleteModal {
    constructor() {
        this.modal = $('#deletePetModal');
        this.form = $('#deletePetForm');
        this.petNameElement = $('#petName');
        this.setupEventListeners();
    }

    /**
     * Configura los event listeners
     */
    setupEventListeners() {
        $(document).on('click', '.delete-pet-btn', (e) => {
            e.preventDefault();
            this.handleDeleteClick(e.currentTarget);
        });
    }

    /**
     * Maneja el click en el botón de eliminar
     * @param {HTMLElement} button - Botón clickeado
     */
    handleDeleteClick(button) {
        const $button = $(button);
        const petName = $button.data('pet-name');
        const petRoute = $button.data('pet-route');

        this.showModal(petName, petRoute);
    }

    /**
     * Muestra el modal con los datos de la mascota
     * @param {string} name - Nombre de la mascota
     * @param {string} route - Ruta para eliminar
     */
    showModal(name, route) {
        this.petNameElement.text(name);
        this.form.attr('action', route);
        this.modal.modal('show');
    }
}

// Auto-inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
    new PetDeleteModal();
});
