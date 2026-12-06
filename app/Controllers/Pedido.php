<?php
namespace App\Controllers;

use App\Models\OrderModel;

class Pedido extends BaseController
{
    public function index()
    {
        return $this->pagina('vista_pedidos/info_pedidos', ['title' => 'Pedidos']);
    }

    public function ajaxList()
    {
        $data = [];
        foreach (model(OrderModel::class)->pendientes() as $order) {
            $data[] = [
                '<div class="d-flex align-items-center gap-2"><span class="avatar-initials" style="width:36px;height:36px;font-size:.8rem">'
                    . esc(mb_strtoupper(mb_substr($order->nombres, 0, 1) . mb_substr($order->apellidos, 0, 1))) . '</span><strong>'
                    . esc(trim($order->nombres . ' ' . $order->apellidos)) . '</strong>'
                    . ($order->customer_id === null ? '<span class="badge bg-light text-muted border ms-1">Sin cuenta</span>' : '') . '</div>',
                '<i class="fa fa-phone text-muted me-1"></i>' . esc($order->telefono),
                '<strong>S/ ' . number_format((float) $order->grand_total, 2) . '</strong>',
                '<span data-order="' . esc($order->created, 'attr') . '">' . esc(date('d/m/Y H:i', strtotime($order->created))) . '</span>',
                '<span class="badge badge-pending rounded-pill px-3 py-2">Pendiente</span>',
                '<a class="btn btn-sm btn-white" href="' . site_url('pedido/info_pedido/' . (int) $order->id) . '"><i class="fa fa-eye me-1"></i>Ver detalle</a>',
            ];
        }
        return $this->response->setJSON([
            'recordsTotal'    => count($data),
            'recordsFiltered' => count($data),
            'data'            => $data,
        ]);
    }

    public function info(int $id)
    {
        $items = model(OrderModel::class)->detalle($id);
        if ($items === []) {
            return redirect()->to('/pedido')->with('error', 'El pedido no existe o ya fue atendido.');
        }
        return $this->pagina('detalle_pedido/pedidos', [
            'title' => 'Pedido #' . $id,
            'id'    => $id,
            'items' => $items,
        ]);
    }

    public function atender()
    {
        if (!model(OrderModel::class)->atender((int) $this->request->getPost('id'))) {
            return redirect()->to('/pedido')->with('error', 'El pedido no existe o ya fue atendido.');
        }
        return redirect()->to('/pedido')->with('success', 'Pedido atendido correctamente.');
    }
}
