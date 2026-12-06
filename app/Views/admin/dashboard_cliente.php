<div class="body-header border-bottom d-flex py-3">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <small class="page-pretitle">Bienvenido(a)</small>
                <h1 class="page-title">Inicio</h1>
            </div>
            <div class="col-auto">
                <a href="<?= site_url('cart') ?>" class="btn btn-white lift"><i class="fa fa-shopping-basket me-2"></i>Mi carrito</a>
            </div>
        </div>
    </div>
</div>

<div class="body d-flex py-lg-4 py-3">
    <div class="container-fluid">
        <div class="card hero mb-4">
            <?= view('template/hero_slides') ?>
            <div class="card-body hero-body p-4 p-lg-5">
                <h2 class="mb-2">¡Hola, <?= esc($nombres) ?>! ¿Qué se te antoja hoy?</h2>
                <p class="mb-4 fs-5">Tenemos <strong><?= (int) $disponibles ?> platos y bebidas</strong> listos para pedir.</p>
                <a href="<?= site_url('producto_pedir') ?>" class="btn btn-light lift"><i class="fa fa-cutlery me-2"></i>Hacer un pedido</a>
                <img class="hero-img d-none d-md-block" src="<?= base_url('assets/img/bienvenida.png') ?>" alt="">
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <a href="<?= site_url('cart') ?>" class="card stat-card lift text-decoration-none tone-red">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="stat-icon"><i class="fa fa-shopping-basket"></i></span>
                        <div><div class="stat-value"><?= (int) $enCarrito ?></div><div class="stat-label">Productos en tu carrito</div></div>
                    </div>
                </a>
            </div>
            <div class="col-md-6">
                <a href="<?= site_url('cart') ?>" class="card stat-card lift text-decoration-none tone-amber">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="stat-icon"><i class="fa fa-money"></i></span>
                        <div><div class="stat-value">S/ <?= number_format($totalCarro, 2) ?></div><div class="stat-label">Total del carrito</div></div>
                    </div>
                </a>
            </div>
        </div>

        <?php if ($destacados !== []): ?>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">Para ti</h2>
                <a href="<?= site_url('producto_pedir') ?>" class="small fw-bold">Ver la carta completa <i class="fa fa-angle-right"></i></a>
            </div>
            <div class="row g-3">
                <?php foreach ($destacados as $p): ?>
                    <div class="col-xl-3 col-md-6">
                        <a href="<?= site_url('producto_pedir') ?>" class="card product-card lift text-decoration-none">
                            <div class="thumb">
                                <img src="<?= esc(base_url('assets/images/' . $p->product_image), 'attr') ?>" alt="<?= esc($p->product_name, 'attr') ?>" loading="lazy">
                                <span class="price-tag">S/ <?= number_format((float) $p->product_price, 2) ?></span>
                            </div>
                            <div class="card-body">
                                <h3 class="title"><?= esc($p->product_name) ?></h3>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
