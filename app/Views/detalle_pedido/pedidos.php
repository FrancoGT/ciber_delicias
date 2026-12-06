<?php $o = $items[0]; ?>
<div class="body-header border-bottom d-flex py-3">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <small class="page-pretitle">Ventas · Pedidos</small>
                <h1 class="page-title">Pedido #<?= (int) $id ?> <span class="badge badge-pending rounded-pill fs-6 align-middle ms-2">Pendiente</span></h1>
            </div>
            <div class="col-auto">
                <a class="btn btn-white" href="<?= site_url('pedido') ?>"><i class="fa fa-arrow-left me-2"></i>Volver</a>
            </div>
        </div>
    </div>
</div>

<div class="body d-flex py-lg-4 py-3">
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header py-3"><i class="fa fa-cutlery me-2 text-danger"></i>Productos del pedido</div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead><tr><th>Producto</th><th class="text-center">Cantidad</th><th class="text-end">Precio</th><th class="text-end">Subtotal</th></tr></thead>
                            <tbody>
                            <?php foreach ($items as $row): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img class="thumb-sm" src="<?= esc(base_url('assets/images/' . $row->product_image), 'attr') ?>" alt="">
                                            <strong><?= esc($row->product_name) ?></strong>
                                        </div>
                                    </td>
                                    <td class="text-center"><span class="badge bg-light text-dark border fs-6"><?= (int) $row->quantity ?></span></td>
                                    <td class="text-end text-muted">S/ <?= number_format((float) $row->product_price, 2) ?></td>
                                    <td class="text-end fw-bold">S/ <?= number_format((float) $row->sub_total, 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr><th colspan="3" class="text-end">Total</th><th class="text-end text-danger">S/ <?= number_format((float) $o->grand_total, 2) ?></th></tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card summary-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="avatar-initials"><?= esc(mb_strtoupper(mb_substr($o->nombres, 0, 1) . mb_substr($o->apellidos, 0, 1))) ?></span>
                            <div>
                                <small class="text-muted">Cliente<?= $o->customer_id === null ? ' · pedido sin cuenta' : '' ?></small>
                                <h2 class="h6 mb-0"><?= esc($o->nombres . ' ' . $o->apellidos) ?></h2>
                            </div>
                        </div>
                        <ul class="list-unstyled mb-4">
                            <li class="mb-2"><i class="fa fa-phone fa-fw text-muted me-2"></i><a href="tel:<?= esc($o->telefono, 'attr') ?>"><?= esc($o->telefono) ?></a></li>
                            <?php if ($o->email): ?><li class="mb-2"><i class="fa fa-envelope fa-fw text-muted me-2"></i><?= esc($o->email) ?></li><?php endif; ?>
                            <li><i class="fa fa-clock-o fa-fw text-muted me-2"></i><?= esc(date('d/m/Y H:i', strtotime($o->created))) ?></li>
                        </ul>
                        <form action="<?= site_url('pedido/atender_pedido') ?>" method="POST" id="form-atender">
                            <?= csrf_field() ?>
                            <input name="id" type="hidden" value="<?= (int) $id ?>">
                            <button class="btn btn-success w-100 py-2" type="submit"><i class="fa fa-check me-2"></i>Marcar como atendido</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $('#form-atender').on('submit', function (e) {
        var form = this; e.preventDefault();
        Swal.fire({ icon: 'question', title: '¿Atender el pedido #<?= (int) $id ?>?', text: 'Saldrá de la lista de pendientes.',
            showCancelButton: true, confirmButtonText: 'Sí, atender', cancelButtonText: 'Cancelar', reverseButtons: true })
            .then(function (r) { if (r.isConfirmed) { form.submit(); } });
    });
</script>
