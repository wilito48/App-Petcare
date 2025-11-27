// Products List - JavaScript con DataTables
$(document).ready(function () {
    // Inicializar DataTables
    var table = $('#table').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        },
        "pageLength": 10,
        "order": [[0, "desc"]], // Ordenar por ID descendente
        "columnDefs": [
            { "orderable": false, "targets": [1, 10] } // Foto y Acciones no ordenables
        ]
    });

    // Filtros personalizados
    $('#filterCategoria').on('change', function () {
        table.column(4).search(this.value).draw();
    });

    $('#filterSubcategoria').on('change', function () {
        table.column(4).search(this.value).draw();
    });

    $('#filterEspecie').on('change', function () {
        table.column(4).search(this.value).draw();
    });

    $('#filterProveedor').on('change', function () {
        table.column(5).search(this.value).draw();
    });

    // Tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // Click en imagen para ampliar
    $(document).on('click', '.product-avatar', function () {
        var src = $(this).attr('src');
        var name = $(this).attr('alt');

        var modal = `
            <div class="modal fade" id="imageModal" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fas fa-image mr-2"></i>${name}
                            </h5>
                            <button type="button" class="close" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        <div class="modal-body text-center p-0">
                            <img src="${src}" class="img-fluid" alt="${name}">
                        </div>
                    </div>
                </div>
            </div>
        `;

        $('#imageModal').remove();
        $('body').append(modal);
        $('#imageModal').modal('show');

        $('#imageModal').on('hidden.bs.modal', function () {
            $(this).remove();
        });
    });
});
