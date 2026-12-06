<?php
namespace App\Controllers;

class Cart extends BaseController
{
    public function index()
    {
        return $this->pagina('cart/info_cart', ['title' => 'Mi carrito']);
    }
}
