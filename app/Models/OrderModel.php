<?php
namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table         = 'orders';
    protected $returnType    = 'object';
    protected $allowedFields = ['customer_id', 'guest_name', 'guest_phone', 'grand_total', 'created', 'modified', 'status'];

    public function pendientes(): array
    {
        return $this->db->table('orders o')
            ->select("o.id, o.customer_id, COALESCE(u.nombres, o.guest_name) AS nombres, COALESCE(u.apellidos, '') AS apellidos, COALESCE(u.telefono, o.guest_phone) AS telefono, o.grand_total, o.created", false)
            ->join('tbl_users u', 'o.customer_id = u.id_user', 'left')
            ->where('o.status', '1')
            ->orderBy('o.created', 'ASC')
            ->get()->getResult();
    }

    public function contarPendientes(): int
    {
        return $this->where('status', '1')->countAllResults();
    }

    public function detalle(int $id): array
    {
        return $this->db->table('orders o')
            ->select("o.id, o.customer_id, o.created, o.grand_total, COALESCE(u.nombres, o.guest_name) AS nombres, COALESCE(u.apellidos, '') AS apellidos, COALESCE(u.telefono, o.guest_phone) AS telefono, u.email, p.product_name, p.product_image, p.product_price, oi.quantity, oi.sub_total", false)
            ->join('order_items oi', 'o.id = oi.order_id')
            ->join('product p', 'oi.product_id = p.product_id')
            ->join('tbl_users u', 'o.customer_id = u.id_user', 'left')
            ->where('o.status', '1')
            ->where('o.id', $id)
            ->get()->getResult();
    }

    /** Marca el pedido pendiente como atendido. Devuelve false si no existe o ya fue atendido. */
    public function atender(int $id): bool
    {
        if ($id < 1 || $this->where('status', '1')->find($id) === null) {
            return false;
        }
        return $this->update($id, ['status' => '0', 'modified' => date('Y-m-d H:i:s')]);
    }

    /**
     * Guarda la orden y sus items en una sola transacción.
     * Sin $customerId es un pedido sin cuenta: se guardan el nombre y el teléfono escritos.
     * @param list<array{id:int,qty:int,subtotal:float}> $items
     */
    public function crearConItems(?int $customerId, float $total, array $items, ?string $guestName = null, ?string $guestPhone = null): ?int
    {
        $now = date('Y-m-d H:i:s');
        $this->db->transStart();
        $orderId = (int) $this->insert([
            'customer_id' => $customerId,
            'guest_name'  => $customerId === null ? $guestName : null,
            'guest_phone' => $customerId === null ? $guestPhone : null,
            'grand_total' => $total,
            'created'     => $now,
            'modified'    => $now,
            'status'      => '1',
        ]);
        $rows = [];
        foreach ($items as $item) {
            $rows[] = [
                'order_id'   => $orderId,
                'product_id' => $item['id'],
                'quantity'   => $item['qty'],
                'sub_total'  => $item['subtotal'],
            ];
        }
        $this->db->table('order_items')->insertBatch($rows);
        $this->db->transComplete();
        return $this->db->transStatus() ? $orderId : null;
    }
}
