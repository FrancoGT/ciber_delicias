<?php
namespace App\Controllers;

use App\Models\ProductModel;

class Producto extends BaseController
{
    /** Filtros de la lista: valor de ?estado= => texto de la pestaña. */
    private const ESTADOS = ['activos' => 'Activos', 'inactivos' => 'Inactivos', 'todos' => 'Todos'];

    public function index()
    {
        $estado = (string) $this->request->getGet('estado');
        if (!array_key_exists($estado, self::ESTADOS)) {
            $estado = 'activos';
        }
        $model   = model(ProductModel::class);
        $activos = $model->where('status', 1)->countAllResults();
        $total   = $model->countAllResults();

        return $this->pagina('vista_productos/info_productos', [
            'title'     => 'Productos',
            'estado'    => $estado,
            'estados'   => self::ESTADOS,
            'conteos'   => ['activos' => $activos, 'inactivos' => $total - $activos, 'todos' => $total],
            'productos' => $model->{$estado}(),
        ]);
    }

    public function registrar()
    {
        return $this->pagina('vista_productos/registrar_producto', ['title' => 'Nuevo producto']);
    }

    public function guardar()
    {
        $post = [
            'product_name'        => trim((string) $this->request->getPost('product_name')),
            'product_description' => trim((string) $this->request->getPost('product_description')),
            'product_price'       => trim((string) $this->request->getPost('product_price')),
            'category'            => (string) $this->request->getPost('category'),
        ];

        $errores = $this->validarProducto($post);
        $imagen  = $this->request->getFile('product_image');
        if ($errores === []) {
            $ok = $this->validate(['product_image' => 'uploaded[product_image]|is_image[product_image]|max_size[product_image,2048]'], [
                'product_image' => [
                    'uploaded' => 'Debe seleccionar una imagen.',
                    'is_image' => 'El archivo debe ser una imagen.',
                    'max_size' => 'La imagen no debe superar 2 MB.',
                ],
            ]);
            if (!$ok) {
                $errores['error_subida'] = 'ERROR: No se pudo guardar la imagen. Seleccione otra.<br>' . esc($this->validator->getError('product_image'));
            }
        }
        if ($errores !== []) {
            return $this->pagina('vista_productos/registrar_producto', $post + $errores + ['title' => 'Nuevo producto']);
        }

        $nombreArchivo = $imagen->getRandomName();
        $imagen->move(FCPATH . 'assets/images', $nombreArchivo);
        $this->ajustarImagen(FCPATH . 'assets/images/' . $nombreArchivo);

        model(ProductModel::class)->insert($post + ['product_image' => $nombreArchivo, 'status' => 1]);
        return redirect()->to('/producto')->with('success', 'Registro guardado correctamente.');
    }

    public function eliminar(int $id)
    {
        if (!model(ProductModel::class)->cambiarEstado($id, 0)) {
            return redirect()->to('/producto')->with('error', 'El producto no existe.');
        }
        return redirect()->to('/producto')->with('success', 'Producto dado de baja.');
    }

    public function recuperar(int $id)
    {
        if (!model(ProductModel::class)->cambiarEstado($id, 1)) {
            return redirect()->to('/producto?estado=inactivos')->with('error', 'El producto no existe.');
        }
        return redirect()->to('/producto?estado=inactivos')->with('success', 'Producto recuperado.');
    }

    /** Reduce la imagen para que quepa en 1024x768 (manteniendo proporción); no agranda las pequeñas. */
    private function ajustarImagen(string $ruta): void
    {
        $dims = @getimagesize($ruta);
        if ($dims === false || ($dims[0] <= 1024 && $dims[1] <= 768)) {
            return;
        }
        try {
            \Config\Services::image()->withFile($ruta)->resize(1024, 768, true)->save($ruta);
        } catch (\Throwable $e) {
            log_message('warning', 'No se pudo redimensionar {ruta}: {msg}', ['ruta' => $ruta, 'msg' => $e->getMessage()]);
        }
    }

    /** @return array<string,string> errores por campo, vacío si es válido */
    private function validarProducto(array $data): array
    {
        if ($data['product_name'] === '') {
            return ['error_name' => 'Debe asignar un Nombre al Producto'];
        }
        if ($data['product_description'] === '') {
            return ['error_description' => 'Debe asignar una Descripción al Producto'];
        }
        if ($data['product_price'] === '') {
            return ['error_price' => 'Debe asignar un Precio al Producto'];
        }
        if (!is_numeric($data['product_price']) || (float) $data['product_price'] <= 0) {
            return ['error_price' => 'El Precio del Producto tiene que ser mayor que Cero'];
        }
        if (!array_key_exists($data['category'], ProductModel::CATEGORIAS)) {
            return ['error_category' => 'Debe elegir la Categoría del Producto (Menú o Extras)'];
        }
        if (model(ProductModel::class)->nombreRepetido($data['product_name'])) {
            return ['name_repetido' => 'Ya existe un Producto Registrado con el Nombre: ' . $data['product_name']];
        }
        return [];
    }
}
