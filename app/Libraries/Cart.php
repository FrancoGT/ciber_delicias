<?php
namespace App\Libraries;

/**
 * Carrito en sesión: reemplaza la librería Cart de CodeIgniter 3,
 * que no existe en CodeIgniter 4. Conserva sus conceptos (rowid, qty,
 * subtotal, total) para que las vistas no cambien.
 */
class Cart
{
    private const KEY = 'cart_contents';

    /** @return array<string, array{rowid:string,id:int,name:string,price:float,qty:int,subtotal:float}> */
    public function contents(): array
    {
        return session()->get(self::KEY) ?? [];
    }

    public function insert(int $id, string $name, float $price, int $qty): void
    {
        if ($qty < 1) {
            return;
        }
        $items = $this->contents();
        $rowid = md5((string) $id);
        $qty  += $items[$rowid]['qty'] ?? 0;
        $items[$rowid] = [
            'rowid'    => $rowid,
            'id'       => $id,
            'name'     => $name,
            'price'    => $price,
            'qty'      => $qty,
            'subtotal' => round($price * $qty, 2),
        ];
        session()->set(self::KEY, $items);
    }

    public function remove(string $rowid): void
    {
        $items = $this->contents();
        unset($items[$rowid]);
        session()->set(self::KEY, $items);
    }

    public function total(): float
    {
        return round(array_sum(array_column($this->contents(), 'subtotal')), 2);
    }

    public function totalItems(): int
    {
        return (int) array_sum(array_column($this->contents(), 'qty'));
    }

    public function destroy(): void
    {
        session()->remove(self::KEY);
    }
}
