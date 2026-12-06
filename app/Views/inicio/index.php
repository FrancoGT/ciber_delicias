<?php
use App\Models\ProductModel;

/** @var array<string, list<object>> $porCategoria */
$iconos = ['menu' => 'fa-cutlery', 'extras' => 'fa-plus-circle'];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="theme-color" content="#B81417">
    <meta name="description" content="Carta de Ciber Delicias: menú del día y extras. Haz tu pedido en línea.">
    <meta name="csrf-header" content="<?= csrf_header() ?>" data-name="<?= csrf_token() ?>" data-hash="<?= csrf_hash() ?>">
    <title>Carta · Ciber Delicias</title>
    <link rel="icon" type="image/png" href="<?= base_url('favicon.png') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('assets/img/apple-touch-icon.png') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/alui/css/al.style.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/alui/css/sweetalert2.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <script src="<?= base_url('assets/vendor/alui/js/libscripts.bundle.js') ?>"></script>
    <script src="<?= base_url('assets/vendor/alui/js/sweetalert2.bundle.js') ?>"></script>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
</head>
<body class="publico">

<header class="publico-bar">
    <div class="container d-flex align-items-center gap-2 py-2">
        <a href="<?= site_url('/') ?>" class="brand-icon d-flex align-items-center text-decoration-none me-auto">
            <img src="<?= base_url('assets/img/brand-mark.png') ?>" alt="">
            <span class="brand-name text-start">Ciber Delicias<small>Nuestra carta</small></span>
        </a>
        <?php if ($conSesion): ?>
            <a href="<?= site_url('dashboard') ?>" class="btn btn-white btn-sm lift"><i class="fa fa-th-large me-1"></i>Ir a mi panel</a>
        <?php endif; ?>
        <a href="#pedido" class="btn btn-primary btn-sm lift">
            <i class="fa fa-shopping-basket me-1"></i>Mi pedido
            <span class="badge bg-white text-danger ms-1 js-cart-count" <?= $enCarrito ? '' : 'hidden' ?>><?= (int) $enCarrito ?></span>
        </a>
    </div>
</header>

<section class="publico-hero">
    <div class="container py-4 py-lg-5">
        <h1 class="mb-2">¿Qué se te antoja hoy?</h1>
        <p class="mb-0 fs-5">Elige tus platos, revisa tu pedido y envíalo. Te llamamos para confirmarlo.</p>
    </div>
</section>

<main class="container py-4">
    <div class="row g-4">
        <div class="col-lg-8">
            <?php if ($porCategoria === []): ?>
                <div class="card"><div class="empty-state">
                    <div class="icon"><i class="fa fa-cutlery"></i></div>
                    <p class="mb-0">Por ahora no hay platos disponibles. ¡Vuelve pronto!</p>
                </div></div>
            <?php endif; ?>

            <?php foreach ($porCategoria as $categoria => $productos): ?>
                <section class="mb-4" aria-labelledby="cat-<?= esc($categoria, 'attr') ?>">
                    <h2 class="catalogo-titulo" id="cat-<?= esc($categoria, 'attr') ?>">
                        <i class="fa <?= $iconos[$categoria] ?? 'fa-cutlery' ?> me-2"></i><?= esc(ProductModel::CATEGORIAS[$categoria]) ?>
                    </h2>
                    <?php if ($categoria === 'menu'): ?>
                        <p class="text-muted mb-3">El <strong>menú completo</strong> (caldo + segundo) sale más a cuenta que pedir los platos por separado.</p>
                    <?php endif; ?>
                    <div class="row g-3">
                        <?php foreach ($productos as $p): $pid = (int) $p->product_id; ?>
                            <div class="col-xl-4 col-sm-6">
                                <div class="card product-card lift">
                                    <div class="thumb">
                                        <img src="<?= esc(base_url('assets/images/' . $p->product_image), 'attr') ?>" alt="<?= esc($p->product_name, 'attr') ?>" loading="lazy">
                                        <span class="price-tag">S/ <?= number_format((float) $p->product_price, 2) ?></span>
                                    </div>
                                    <div class="card-body">
                                        <h3 class="title"><?= esc($p->product_name) ?></h3>
                                        <p class="desc mb-2"><?= esc($p->product_description) ?></p>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="qty-stepper">
                                                <button type="button" data-step="-1" aria-label="Quitar uno">−</button>
                                                <input type="number" min="1" max="99" value="1" id="qty-<?= $pid ?>" aria-label="Cantidad de <?= esc($p->product_name, 'attr') ?>">
                                                <button type="button" data-step="1" aria-label="Agregar uno">+</button>
                                            </div>
                                            <button type="button" class="btn btn-primary flex-grow-1 js-agregar" data-productid="<?= $pid ?>" data-name="<?= esc($p->product_name, 'attr') ?>">
                                                <i class="fa fa-cart-plus me-1"></i>Agregar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>

        <aside class="col-lg-4">
            <div class="card summary-card pedido-panel" id="pedido">
                <div class="card-body">
                    <h2 class="h5 mb-2"><i class="fa fa-shopping-basket me-2 text-danger"></i>Tu pedido</h2>
                    <div id="pedido-items"><?= view('inicio/carrito', ['items' => $items]) ?></div>
                    <div class="d-flex justify-content-between align-items-end border-top pt-3 mt-2 mb-3">
                        <span class="fw-bold">Total</span>
                        <span class="total" id="pedido-total">S/ <?= number_format($total, 2) ?></span>
                    </div>
                    <form action="<?= site_url('inicio/pedir') ?>" method="POST" novalidate>
                        <?= csrf_field() ?>
                        <?php if ($esCliente): ?>
                            <p class="small text-muted"><i class="fa fa-user-circle me-1"></i>Pedirás como <strong><?= esc($nombres) ?></strong>, con los datos de tu cuenta.</p>
                        <?php else: ?>
                            <div class="mb-2">
                                <label class="form-label small fw-bold" for="guest_name">Tu nombre</label>
                                <input class="form-control" id="guest_name" name="guest_name" type="text" maxlength="150" autocomplete="name" required
                                       placeholder="Ej. María Quispe" value="<?= esc(old('guest_name') ?? '', 'attr') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold" for="guest_phone">Teléfono</label>
                                <input class="form-control" id="guest_phone" name="guest_phone" type="tel" maxlength="20" autocomplete="tel" inputmode="tel" required
                                       placeholder="Ej. 987654321" value="<?= esc(old('guest_phone') ?? '', 'attr') ?>">
                            </div>
                        <?php endif; ?>
                        <button class="btn btn-primary w-100 py-2" type="submit" id="btn-pedir" <?= $enCarrito ? '' : 'disabled' ?>>
                            <i class="fa fa-paper-plane me-2"></i>Enviar pedido
                        </button>
                    </form>
                    <p class="small text-muted mt-3 mb-0"><i class="fa fa-info-circle me-1"></i>El restaurante te llamará para confirmar tu pedido.</p>
                </div>
            </div>
        </aside>
    </div>
</main>

<footer class="container text-muted small py-4 d-flex justify-content-between flex-wrap gap-2 border-top">
    <span>© <?= date('Y') ?> Ciber Delicias Express · Arequipa, Perú</span>
    <span>Hecho con <i class="fa fa-heart text-danger"></i> por Programadores Raros</span>
</footer>

<script>
    function pintarPedido(html, xhr) {
        var n = +xhr.getResponseHeader('X-Cart-Count'), total = xhr.getResponseHeader('X-Cart-Total') || '0.00';
        $('#pedido-items').html(html);
        $('#pedido-total').text('S/ ' + total);
        $('.js-cart-count').text(n).prop('hidden', !n);
        $('#btn-pedir').prop('disabled', !n);
    }
    function errorPedido() {
        Swal.fire({ icon: 'error', title: 'No se pudo actualizar tu pedido', text: 'Recarga la página e inténtalo de nuevo.' });
    }
    $(document).on('click', '.js-agregar', function () {
        var $b = $(this), id = $b.data('productid'), qty = $('#qty-' + id).val();
        $b.prop('disabled', true);
        $.ajax({
            url: '<?= site_url('inicio/agregar') ?>', method: 'POST', data: { product_id: id, quantity: qty },
            success: function (html, _, xhr) { pintarPedido(html, xhr); toast('success', qty + ' × ' + $b.data('name') + ' agregado'); $('#qty-' + id).val(1); },
            error: errorPedido,
            complete: function () { $b.prop('disabled', false); }
        });
    });
    $(document).on('click', '.js-quitar', function () {
        $.ajax({
            url: '<?= site_url('inicio/quitar') ?>', method: 'POST', data: { row_id: $(this).data('row') },
            success: function (html, _, xhr) { pintarPedido(html, xhr); },
            error: errorPedido
        });
    });
</script>
<?php foreach (['success', 'error'] as $key): if ($msg = session()->getFlashdata($key)): ?>
<script>
<?php if ($key === 'success'): ?>
    Swal.fire({ icon: 'success', title: '¡Pedido enviado!', text: <?= json_encode($msg, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) ?> });
<?php else: ?>
    Swal.fire({ icon: 'error', title: 'Revisa lo siguiente', text: <?= json_encode($msg, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) ?> });
<?php endif; ?>
</script>
<?php endif; endforeach; ?>
</body>
</html>
