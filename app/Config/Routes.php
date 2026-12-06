<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */
$routes->setAutoRoute(false);

// Página de inicio pública: catálogo y pedido sin cuenta
$routes->get('/', 'Inicio::index');
$routes->get('inicio/carrito', 'Inicio::carrito');
$routes->post('inicio/agregar', 'Inicio::agregar', ['filter' => 'csrf']);
$routes->post('inicio/quitar', 'Inicio::quitar', ['filter' => 'csrf']);
$routes->post('inicio/pedir', 'Inicio::pedir', ['filter' => 'csrf']);

// Acceso (solo escribiendo /login en la dirección)
$routes->get('login', 'Login::index');
$routes->get('login/index', 'Login::index');
$routes->post('login', 'Login::login', ['filter' => 'csrf']);
$routes->post('logout', 'Login::logout', ['filter' => 'csrf']);

// Cualquier usuario autenticado
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('dashboard/index', 'Dashboard::index');
});

// Administrador (tipo = 1)
$routes->group('', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('producto', 'Producto::index');
    $routes->get('producto/registrar_producto', 'Producto::registrar');
    $routes->post('producto/guardar_producto', 'Producto::guardar', ['filter' => 'csrf']);
    $routes->post('producto/eliminar_producto/(:num)', 'Producto::eliminar/$1', ['filter' => 'csrf']);

    $routes->post('producto/recuperar_producto/(:num)', 'Producto::recuperar/$1', ['filter' => 'csrf']);
    // Antigua vista de inactivos: ahora es un filtro de /producto.
    $routes->addRedirect('producto_inactivo', 'producto?estado=inactivos');

    $routes->get('pedido', 'Pedido::index');
    $routes->get('pedido/ajax_list', 'Pedido::ajaxList');
    $routes->get('pedido/info_pedido/(:num)', 'Pedido::info/$1');
    $routes->post('pedido/atender_pedido', 'Pedido::atender', ['filter' => 'csrf']);
});

// Cliente (tipo = 2)
$routes->group('', ['filter' => 'auth:cliente'], static function ($routes) {
    $routes->get('producto_pedir', 'ProductoPedir::index');
    $routes->get('producto_pedir/load_cart', 'ProductoPedir::loadCart');
    $routes->post('producto_pedir/add_to_cart', 'ProductoPedir::addToCart', ['filter' => 'csrf']);
    $routes->post('producto_pedir/delete_cart', 'ProductoPedir::deleteCart', ['filter' => 'csrf']);
    $routes->post('producto_pedir/realizar_compra', 'ProductoPedir::realizarCompra', ['filter' => 'csrf']);
    $routes->get('cart', 'Cart::index');
});
