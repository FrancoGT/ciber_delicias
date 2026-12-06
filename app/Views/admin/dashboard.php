<div class="body-header border-bottom d-flex py-3">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <small class="page-pretitle">Panel de administración</small>
                <h1 class="page-title">Inicio</h1>
            </div>
            <div class="col-auto">
                <a href="<?= site_url('producto/registrar_producto') ?>" class="btn btn-primary lift"><i class="fa fa-plus me-2"></i>Nuevo producto</a>
            </div>
        </div>
    </div>
</div>

<div class="body d-flex py-lg-4 py-3">
    <div class="container-fluid">
        <div class="card hero mb-4">
            <?= view('template/hero_slides') ?>
            <div class="card-body hero-body p-4 p-lg-5">
                <h2 class="mb-2">¡Hola, <?= esc($nombres) ?>!</h2>
                <?php if ($pendientes > 0): ?>
                    <p class="mb-4 fs-5">Tienes <strong><?= $pendientes ?> pedido<?= $pendientes === 1 ? '' : 's' ?> pendiente<?= $pendientes === 1 ? '' : 's' ?></strong> esperando atención.</p>
                    <a href="<?= site_url('pedido') ?>" class="btn btn-light lift"><i class="fa fa-list-alt me-2"></i>Ver pedidos</a>
                <?php else: ?>
                    <p class="mb-4 fs-5">Todo al día: no hay pedidos pendientes.</p>
                    <a href="<?= site_url('producto') ?>" class="btn btn-light lift"><i class="fa fa-cutlery me-2"></i>Revisar la carta</a>
                <?php endif; ?>
                <img class="hero-img d-none d-md-block" src="<?= base_url('assets/img/bienvenida.png') ?>" alt="">
            </div>
        </div>

        <div class="row g-3 mb-4">
            <?php foreach ([
                ['tone-red',   'fa-bell',      $pendientes, 'Pedidos pendientes', 'pedido'],
                ['tone-green', 'fa-check',     $atendidos,  'Pedidos atendidos',  'pedido'],
                ['tone-amber', 'fa-cutlery',   $activos,    'Productos activos',  'producto'],
                ['tone-ink',   'fa-archive',   $inactivos,  'Productos inactivos','producto?estado=inactivos'],
            ] as [$tone, $icon, $value, $label, $url]): ?>
                <div class="col-xl-3 col-sm-6">
                    <a href="<?= site_url($url) ?>" class="card stat-card lift text-decoration-none <?= $tone ?>">
                        <div class="card-body d-flex align-items-center gap-3">
                            <span class="stat-icon"><i class="fa <?= $icon ?>"></i></span>
                            <div>
                                <div class="stat-value"><?= (int) $value ?></div>
                                <div class="stat-label"><?= $label ?></div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <span>Últimos pedidos pendientes</span>
                <a href="<?= site_url('pedido') ?>" class="small fw-bold">Ver todos <i class="fa fa-angle-right"></i></a>
            </div>
            <?php if ($ultimos === []): ?>
                <div class="empty-state">
                    <div class="icon"><i class="fa fa-check"></i></div>
                    <p class="mb-0">No hay pedidos pendientes.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th>Cliente</th><th>Teléfono</th><th>Total</th><th>Fecha</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($ultimos as $o): ?>
                            <tr>
                                <td class="fw-bold"><?= esc($o->nombres . ' ' . $o->apellidos) ?></td>
                                <td><?= esc($o->telefono) ?></td>
                                <td class="fw-bold">S/ <?= number_format((float) $o->grand_total, 2) ?></td>
                                <td class="text-muted"><?= esc(date('d/m/Y H:i', strtotime($o->created))) ?></td>
                                <td class="text-end"><a class="btn btn-sm btn-white" href="<?= site_url('pedido/info_pedido/' . (int) $o->id) ?>">Atender</a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
