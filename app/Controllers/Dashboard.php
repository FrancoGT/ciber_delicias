<?php
namespace App\Controllers;

use App\Libraries\Cart;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UsuarioModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $productos = model(ProductModel::class);

        if ((int) session()->get('tipo') === UsuarioModel::TIPO_ADMIN) {
            $pedidos = model(OrderModel::class);
            return $this->pagina('admin/dashboard', [
                'title'      => 'Inicio',
                'activos'    => $productos->where('status', 1)->countAllResults(),
                'inactivos'  => $productos->where('status', 0)->countAllResults(),
                'atendidos'  => $pedidos->where('status', '0')->countAllResults(),
                'ultimos'    => array_slice($pedidos->pendientes(), 0, 5),
            ]);
        }

        $cart = new Cart();
        return $this->pagina('admin/dashboard_cliente', [
            'title'      => 'Inicio',
            'disponibles'=> $productos->where('status', 1)->countAllResults(),
            'totalCarro' => $cart->total(),
            'destacados' => array_slice($productos->activos(), 0, 4),
        ]);
    }
}
