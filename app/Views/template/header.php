<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="theme-color" content="#B81417">
    <meta name="csrf-header" content="<?= csrf_header() ?>" data-name="<?= csrf_token() ?>" data-hash="<?= csrf_hash() ?>">
    <title><?= esc($title) ?> · Ciber Delicias</title>
    <link rel="icon" type="image/png" href="<?= base_url('favicon.png') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('assets/img/apple-touch-icon.png') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/alui/css/al.style.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/alui/css/layout.k.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/alui/css/dataTables.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/alui/css/sweetalert2.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <script src="<?= base_url('assets/vendor/alui/js/libscripts.bundle.js') ?>"></script>
    <script src="<?= base_url('assets/vendor/alui/js/dataTables.bundle.js') ?>"></script>
    <script src="<?= base_url('assets/vendor/alui/js/sweetalert2.bundle.js') ?>"></script>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
</head>
<body>
<div id="layout-k" class="theme-delicias">

    <!-- Barra superior -->
    <div class="navigation navbar px-lg-3 px-2 py-lg-3 py-2">
        <a href="<?= site_url('dashboard') ?>" class="brand-icon d-flex align-items-center">
            <img src="<?= base_url('assets/img/brand-mark.png') ?>" alt="">
            <span class="brand-name text-start">Ciber Delicias<small>Sistema de pedidos</small></span>
        </a>
        <ul class="nav navbar-nav flex-row flex-grow-1 justify-content-end align-items-center gap-1">
            <?php if ($esAdmin): ?>
                <li class="nav-item">
                    <a class="nav-link cart-pill py-2 px-3" href="<?= site_url('pedido') ?>" title="Pedidos pendientes">
                        <i class="fa fa-bell fa-lg"></i>
                        <?php if ($pendientes > 0): ?><span class="badge"><?= $pendientes ?></span><?php endif; ?>
                    </a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link cart-pill py-2 px-3" href="<?= site_url('cart') ?>" title="Mi carrito">
                        <i class="fa fa-shopping-basket fa-lg"></i>
                        <span class="badge js-cart-count" <?= $enCarrito ? '' : 'hidden' ?>><?= $enCarrito ?></span>
                    </a>
                </li>
            <?php endif; ?>
            <li class="nav-item d-none d-md-block">
                <span class="topbar-chip"><i class="fa fa-user-circle"></i><?= esc($nombres) ?></span>
            </li>
            <li class="nav-item d-block d-xl-none">
                <a class="nav-link py-2 px-3 menu-toggle" href="#" aria-label="Abrir menú"><i class="fa fa-bars fa-lg"></i></a>
            </li>
        </ul>
    </div>
