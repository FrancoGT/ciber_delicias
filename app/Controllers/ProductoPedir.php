<?php
namespace App\Controllers;

use App\Libraries\Cart;
use App\Models\OrderModel;
use App\Models\ProductModel;

class ProductoPedir extends BaseController
{
    private Cart $cart;

    public function __construct()
    {
        $this->cart = new Cart();
    }

    public function index()
    {
        return $this->pagina('pedido_productos/productos_pedir', [
            'title'     => 'Hacer pedido',
            'productos' => model(ProductModel::class)->activos(),
        ]);
    }

    public function addToCart()
    {
        // El precio se toma de la base de datos, no del navegador.
        $product = model(ProductModel::class)->where('status', 1)->find((int) $this->request->getPost('product_id'));
        if ($product) {
            $qty = max(1, (int) $this->request->getPost('quantity'));
            $this->cart->insert((int) $product->product_id, $product->product_name, (float) $product->product_price, $qty);
        }
        return $this->respuestaCarrito();
    }

    public function loadCart()
    {
        return $this->respuestaCarrito();
    }

    public function deleteCart()
    {
        $this->cart->remove((string) $this->request->getPost('row_id'));
        return $this->respuestaCarrito();
    }

    public function realizarCompra()
    {
        if ($this->cart->totalItems() <= 0) {
            return redirect()->to('/producto_pedir')->with('error', 'El carrito está vacío.');
        }
        $orderId = model(OrderModel::class)->crearConItems(
            (int) session()->get('user_id'),
            $this->cart->total(),
            array_values($this->cart->contents())
        );
        if ($orderId === null) {
            return redirect()->to('/cart')->with('error', 'No se pudo registrar la orden. Intente nuevamente.');
        }
        $this->cart->destroy();
        return redirect()->to('/producto_pedir')->with('success', 'Orden enviada exitosamente.');
    }

    /** HTML de las filas del carrito + contador para el ícono de la barra superior. */
    private function respuestaCarrito()
    {
        return $this->response
            ->setHeader('X-Cart-Count', (string) $this->cart->totalItems())
            ->setHeader('X-Cart-Total', number_format($this->cart->total(), 2, '.', ''))
            ->setBody(view('cart/items', ['items' => $this->cart->contents(), 'total' => $this->cart->total()]));
    }
}
