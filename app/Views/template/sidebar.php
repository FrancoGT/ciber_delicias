<?php
/**
 * Menú lateral único para ambos roles.
 * Cada ítem: [ruta, icono Font Awesome 4.7, texto, contador opcional].
 */
$menu = $esAdmin
    ? [
        'Inicio'  => [['dashboard', 'fa-home', 'Inicio']],
        'Gestión' => [
            ['producto', 'fa-cutlery', 'Productos'],
        ],
        'Ventas'  => [['pedido', 'fa-list-alt', 'Pedidos', $pendientes]],
    ]
    : [
        'Inicio'  => [['dashboard', 'fa-home', 'Inicio']],
        'Pedidos' => [
            ['producto_pedir', 'fa-cutlery', 'Hacer pedido'],
            ['cart', 'fa-shopping-basket', 'Mi carrito', $enCarrito],
        ],
    ];
$iniciales = mb_strtoupper(mb_substr($nombres, 0, 1) . mb_substr($apellidos, 0, 1));
// Nombre corto para la tarjeta: primer nombre + primer apellido.
$nombreCorto = trim(strtok($nombres, ' ') . ' ' . strtok($apellidos, ' '));
?>
    <!-- Barra lateral -->
    <div class="sidebar py-3">
        <div class="d-flex flex-column h-100">
            <div class="user-card d-flex align-items-center gap-3">
                <span class="avatar-initials"><?= esc($iniciales) ?></span>
                <div class="min-w-0 flex-grow-1">
                    <small>Bienvenido(a)</small>
                    <h6 class="mb-0 text-white" title="<?= esc(trim($nombres . ' ' . $apellidos), 'attr') ?>"><?= esc($nombreCorto) ?></h6>
                    <span class="role"><?= $esAdmin ? 'Administrador' : 'Cliente' ?></span>
                </div>
            </div>

            <ul class="menu-list flex-grow-1 mt-1 px-4">
                <?php foreach ($menu as $seccion => $items): ?>
                    <li class="divider mt-3 py-2 border-top"><small><?= esc(mb_strtoupper($seccion)) ?></small></li>
                    <?php foreach ($items as $item):
                        [$ruta, $icono, $texto] = $item;
                        $activo = $actual === $ruta || str_starts_with($actual, $ruta . '/');
                        if ($ruta === 'producto' && str_starts_with($actual, 'producto_')) { $activo = false; } ?>
                        <li>
                            <a class="m-link <?= $activo ? 'active' : '' ?>" href="<?= site_url($ruta) ?>" <?= $activo ? 'aria-current="page"' : '' ?>>
                                <i class="fa <?= $icono ?>"></i><span><?= esc($texto) ?></span>
                                <?php if ($ruta === 'cart'): ?>
                                    <span class="count js-cart-count" <?= $enCarrito ? '' : 'hidden' ?>><?= (int) $enCarrito ?></span>
                                <?php elseif (!empty($item[3])): ?>
                                    <span class="count"><?= (int) $item[3] ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </ul>

            <button type="button" class="btn logout-btn" onclick="postTo('<?= site_url('logout') ?>')">
                <i class="fa fa-sign-out me-2"></i>Cerrar sesión
            </button>
        </div>
    </div>

    <!-- Panel principal -->
    <div class="main px-lg-4 px-1">
