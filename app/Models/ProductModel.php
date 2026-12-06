<?php
namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'product';
    protected $primaryKey    = 'product_id';
    protected $returnType    = 'object';
    protected $allowedFields = ['product_name', 'product_description', 'product_price', 'category', 'product_image', 'status'];

    /** Categorías de la carta: valor en la base => nombre visible. */
    public const CATEGORIAS = ['menu' => 'Menú', 'extras' => 'Extras'];

    public function activos(): array
    {
        return $this->where('status', 1)->orderBy('category')->orderBy('product_price', 'DESC')->findAll();
    }

    public function inactivos(): array
    {
        return $this->where('status', 0)->orderBy('category')->orderBy('product_price', 'DESC')->findAll();
    }

    /** Activos e inactivos juntos: primero los activos. */
    public function todos(): array
    {
        return $this->orderBy('status', 'DESC')->orderBy('category')->orderBy('product_price', 'DESC')->findAll();
    }

    /** ¿Hay otro producto activo con el mismo nombre? */
    public function nombreRepetido(string $nombre, ?int $exceptoId = null): bool
    {
        $builder = $this->where('product_name', $nombre)->where('status', 1);
        if ($exceptoId !== null) {
            $builder->where('product_id !=', $exceptoId);
        }
        return $builder->countAllResults() > 0;
    }

    /** Activa (1) o da de baja (0). Devuelve false si el producto no existe. */
    public function cambiarEstado(int $id, int $status): bool
    {
        if ($id < 1 || $this->find($id) === null) {
            return false;
        }
        return $this->update($id, ['status' => $status]);
    }
}
