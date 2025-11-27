/**
 * Page Title Manager
 * Gestiona los títulos de página de forma centralizada
 * Elimina la necesidad de <script>document.title = "..."</script> inline
 * 
 * @usage En el layout: <body data-page-title="@yield('page-title', 'Dashboard')">
 * @usage En la vista: @section('page-title', 'Mi Título')
 */

class PageTitleManager {
    constructor() {
        this.appName = 'Petcare';
        this.separator = ' | ';
        this.init();
    }

    /**
     * Inicializa el gestor de títulos
     */
    init() {
        this.setTitleFromDataAttribute();
    }

    /**
     * Establece el título desde el data attribute del body
     */
    setTitleFromDataAttribute() {
        const pageTitle = document.body.dataset.pageTitle;
        if (pageTitle) {
            this.set(pageTitle);
        }
    }

    /**
     * Establece el título de la página
     * @param {string} title - Título de la página
     * @param {boolean} includeAppName - Si incluir el nombre de la app
     */
    set(title, includeAppName = true) {
        if (includeAppName) {
            document.title = `${title}${this.separator}${this.appName}`;
        } else {
            document.title = title;
        }
    }

    /**
     * Obtiene el título actual
     * @returns {string}
     */
    get() {
        return document.title;
    }

    /**
     * Actualiza solo la parte del título (sin el app name)
     * @param {string} newTitle
     */
    update(newTitle) {
        this.set(newTitle);
    }
}

// Auto-inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
    window.pageTitleManager = new PageTitleManager();
});

// Exportar para uso global
window.PageTitleManager = PageTitleManager;
