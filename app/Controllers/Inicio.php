<?php
namespace App\Controllers;

use App\Libraries\Cart;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UsuarioModel;

/**
 * Página de inicio pública: catálogo agrupado por categoría y pedido sin cuenta.
 * No enlaza al login: el personal entra escribiendo /login en la dirección.
 */
class Inicio extends BaseController
{
    private Cart $cart;

    public function __construct()
    {
        $this->cart = new Cart();
    }

    public function index()
    {
        $porCategoria = array_fill_keys(array_keys(ProductModel::CATEGORIAS), []);
        foreach (model(ProductModel::class)->activos() as $p) {
            $porCategoria[$p->category][] = $p;
        }
        $session = session();

        return view('inicio/index', [
            'porCategoria' => array_filter($porCategoria),
            'conSesion'    => (bool) $session->get('user_id'),
            'esCliente'    => (int) $session->get('tipo') === UsuarioModel::TIPO_CLIENTE,
            'nombres'      => (string) $session->get('nombres'),
            'enCarrito'    => $this->cart->totalItems(),
            'items'        => $this->cart->contents(),
            'total'        => $this->cart->total(),
        ]);
    }

    public function carrito()
    {
        return $this->respuestaCarrito();
    }

    public function agregar()
    {
        // El precio se toma de la base de datos, no del navegador.
        $product = model(ProductModel::class)->where('status', 1)->find((int) $this->request->getPost('product_id'));
        if ($product) {
            $qty = min(99, max(1, (int) $this->request->getPost('quantity')));
            $this->cart->insert((int) $product->product_id, $product->product_name, (float) $product->product_price, $qty);
        }
        return $this->respuestaCarrito();
    }

    public function quitar()
    {
        $this->cart->remove((string) $this->request->getPost('row_id'));
        return $this->respuestaCarrito();
    }

    public function pedir()
    {
        if ($this->cart->totalItems() <= 0) {
            return redirect()->to('/#pedido')->with('error', 'Tu pedido está vacío. Elige al menos un plato.');
        }

        // Un cliente con cuenta pide a su nombre; cualquier otro (visitante o personal) deja nombre y teléfono.
        $session   = session();
        $clienteId = (int) $session->get('tipo') === UsuarioModel::TIPO_CLIENTE ? (int) $session->get('user_id') : null;
        $nombre    = null;
        $telefono  = null;

        if ($clienteId === null) {
            $nombre   = preg_replace('/\s+/u', ' ', trim((string) $this->request->getPost('guest_name')));
            $telefono = preg_replace('/[\s-]+/', '', (string) $this->request->getPost('guest_phone'));
            if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 150) {
                return redirect()->to('/#pedido')->withInput()->with('error', 'Escribe tu nombre para saber a quién entregar el pedido.');
            }
            if (!preg_match('/^\+?\d{6,15}$/', $telefono)) {
                return redirect()->to('/#pedido')->withInput()->with('error', 'Escribe un teléfono válido (solo números, de 6 a 15 dígitos).');
            }
            // Freno básico contra envíos repetidos o automáticos: 3 pedidos por minuto por conexión.
            if (!service('throttler')->check('pedido-' . md5($this->request->getIPAddress()), 3, MINUTE)) {
                return redirect()->to('/#pedido')->withInput()->with('error', 'Has enviado varios pedidos seguidos. Espera un minuto e inténtalo de nuevo.');
            }
        }

        $orderId = model(OrderModel::class)->crearConItems(
            $clienteId,
            $this->cart->total(),
            array_values($this->cart->contents()),
            $nombre,
            $telefono
        );
        if ($orderId === null) {
            return redirect()->to('/#pedido')->withInput()->with('error', 'No se pudo registrar el pedido. Inténtalo de nuevo.');
        }
        $this->cart->destroy();

        $aviso = $clienteId === null
            ? "Pedido #{$orderId} enviado. Te llamaremos al {$telefono} para confirmarlo."
            : "Pedido #{$orderId} enviado. Te contactaremos para confirmarlo.";
        return redirect()->to('/')->with('success', $aviso);
    }

    /** HTML del panel «Tu pedido» + contador y total en cabeceras. */
    private function respuestaCarrito()
    {
        return $this->response
            ->setHeader('X-Cart-Count', (string) $this->cart->totalItems())
            ->setHeader('X-Cart-Total', number_format($this->cart->total(), 2, '.', ''))
            ->setBody(view('inicio/carrito', ['items' => $this->cart->contents()]));
    }
}
