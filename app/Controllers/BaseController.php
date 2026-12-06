<?php

namespace App\Controllers;

use App\Libraries\Cart;
use App\Models\OrderModel;
use App\Models\UsuarioModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * @param CLIRequest|IncomingRequest $request
     *
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        $this->helpers = ['url', 'form'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);
    }

    /**
     * Arma la página del panel: header (barra superior) + menú lateral según rol + vista + footer.
     * $data['title'] se usa en <title>; el resto lo recibe la vista.
     */
    protected function pagina(string $vista, array $data = []): string
    {
        $session = session();
        $esAdmin = (int) $session->get('tipo') === UsuarioModel::TIPO_ADMIN;

        $layout = [
            'title'      => $data['title'] ?? 'Ciber Delicias',
            'esAdmin'    => $esAdmin,
            'nombres'    => (string) $session->get('nombres'),
            'apellidos'  => (string) $session->get('apellidos'),
            'actual'     => trim(uri_string(), '/'),
            'pendientes' => $esAdmin ? model(OrderModel::class)->contarPendientes() : 0,
            'enCarrito'  => $esAdmin ? 0 : (new Cart())->totalItems(),
        ];

        return view('template/header', $layout)
            . view('template/sidebar', $layout)
            . view($vista, $data + $layout)
            . view('template/footer', $layout);
    }
}
