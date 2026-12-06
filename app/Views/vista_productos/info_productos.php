<?php
use App\Models\ProductModel;

$vacios = [
    'activos'   => ['fa-cutlery', 'No hay productos activos', 'Registra un plato o recupera uno de los inactivos.'],
    'inactivos' => ['fa-archive', 'No hay productos inactivos', 'Los productos que des de baja aparecerán aquí.'],
    'todos'     => ['fa-cutlery', 'Aún no hay productos', 'Registra el primer plato de la carta.'],
];
?>
<div class="body-header border-bottom d-flex py-3">
    <div class="container-fluid">
        <div class="row align-items-center g-2">
            <div class="col">
                <small class="page-pretitle">Gestión · <?= $conteos['activos'] ?> activo<?= $conteos['activos'] === 1 ? '' : 's' ?>, <?= $conteos['inactivos'] ?> inactivo<?= $conteos['inactivos'] === 1 ? '' : 's' ?></small>
                <h1 class="page-title">Productos</h1>
            </div>
            <div class="col-md-auto d-flex gap-2 flex-wrap">
                <div class="search-box"><i class="fa fa-search"></i>
                    <input type="search" class="form-control" placeholder="Buscar producto…" data-filter="#grid-productos" aria-label="Buscar producto">
                </div>
                <a href="<?= site_url('producto/registrar_producto') ?>" class="btn btn-primary lift"><i class="fa fa-plus me-2"></i>Nuevo producto</a>
            </div>
        </div>
        <nav class="estado-tabs mt-3" aria-label="Filtrar por estado">
            <?php foreach ($estados as $valor => $texto): ?>
                <a href="<?= site_url('producto') . ($valor === 'activos' ? '' : '?estado=' . $valor) ?>"
                   class="<?= $valor === $estado ? 'active' : '' ?>" <?= $valor === $estado ? 'aria-current="page"' : '' ?>>
                    <?= esc($texto) ?> <span class="n"><?= (int) $conteos[$valor] ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
</div>

<div class="body d-flex py-lg-4 py-3">
    <div class="container-fluid">
        <?php if ($productos === []): [$icono, $titulo, $texto] = $vacios[$estado]; ?>
            <div class="card"><div class="empty-state">
                <div class="icon"><i class="fa <?= $icono ?>"></i></div>
                <h2 class="h5 text-body"><?= esc($titulo) ?></h2>
                <p><?= esc($texto) ?></p>
                <?php if ($estado !== 'inactivos'): ?>
                    <a href="<?= site_url('producto/registrar_producto') ?>" class="btn btn-primary"><i class="fa fa-plus me-2"></i>Nuevo producto</a>
                <?php endif; ?>
            </div></div>
        <?php else: ?>
            <div class="row g-3" id="grid-productos" data-empty="#sin-resultados">
                <?php foreach ($productos as $p): $activo = (int) $p->status === 1; $pid = (int) $p->product_id; ?>
                    <div class="col-xxl-3 col-xl-4 col-md-6" data-search="<?= esc($p->product_name . ' ' . $p->product_description . ' ' . (ProductModel::CATEGORIAS[$p->category] ?? ''), 'attr') ?>">
                        <div class="card product-card lift<?= $activo ? '' : ' inactive' ?>">
                            <div class="thumb">
                                <img src="<?= esc(base_url('assets/images/' . $p->product_image), 'attr') ?>" alt="<?= esc($p->product_name, 'attr') ?>" loading="lazy">
                                <?php if (!$activo): ?><span class="status-chip off">Inactivo</span><?php endif; ?>
                                <span class="price-tag">S/ <?= number_format((float) $p->product_price, 2) ?></span>
                            </div>
                            <div class="card-body">
                                <span class="cat-chip cat-<?= esc($p->category, 'attr') ?>"><?= esc(ProductModel::CATEGORIAS[$p->category] ?? $p->category) ?></span>
                                <h3 class="title"><?= esc($p->product_name) ?></h3>
                                <p class="desc mb-2"><?= esc($p->product_description) ?></p>
                                <?php if ($activo): ?>
                                    <button type="button" class="btn btn-sm btn-outline-danger align-self-start"
                                            data-confirm-post="<?= site_url('producto/eliminar_producto/' . $pid) ?>"
                                            data-title="¿Dar de baja «<?= esc($p->product_name, 'attr') ?>»?"
                                            data-text="Dejará de mostrarse a los clientes. Podrás recuperarlo desde el filtro Inactivos."
                                            data-ok="Sí, dar de baja">
                                        <i class="fa fa-archive me-1"></i>Dar de baja
                                    </button>
                                <?php else: ?>
                                    <button type="button" class="btn btn-sm btn-outline-success align-self-start"
                                            data-confirm-post="<?= site_url('producto/recuperar_producto/' . $pid) ?>"
                                            data-title="¿Recuperar «<?= esc($p->product_name, 'attr') ?>»?"
                                            data-text="Volverá a mostrarse a los clientes."
                                            data-icon="question" data-ok="Sí, recuperar">
                                        <i class="fa fa-undo me-1"></i>Recuperar
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div id="sin-resultados" class="card d-none"><div class="empty-state">
                <div class="icon"><i class="fa fa-search"></i></div><p class="mb-0">Ningún producto coincide con la búsqueda.</p>
            </div></div>
        <?php endif; ?>
    </div>
</div>
