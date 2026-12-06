<div class="body-header border-bottom d-flex py-3">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <small class="page-pretitle">Ventas</small>
                <h1 class="page-title">Pedidos pendientes</h1>
            </div>
            <div class="col-auto">
                <span class="badge badge-pending rounded-pill px-3 py-2 fs-6"><i class="fa fa-clock-o me-1"></i><?= (int) $pendientes ?> por atender</span>
            </div>
        </div>
    </div>
</div>

<div class="body d-flex py-lg-4 py-3">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <table id="datatable_pedidos" class="table w-100">
                    <thead>
                        <tr><th>Cliente</th><th>Teléfono</th><th>Total</th><th>Fecha y hora</th><th>Estado</th><th></th></tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    $(function () {
        $('#datatable_pedidos').DataTable({
            ajax: '<?= site_url('pedido/ajax_list') ?>',
            order: [[3, 'asc']],
            columnDefs: [{ targets: [4, 5], orderable: false, searchable: false }, { targets: 5, className: 'text-end' }],
            language: { emptyTable: 'No hay pedidos pendientes. ¡Todo al día!' }
        });
    });
</script>
