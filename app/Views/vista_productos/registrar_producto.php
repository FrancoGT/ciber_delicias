<?php
$invalid = static fn (?string $msg): string => $msg ? ' is-invalid' : '';
?>
<div class="body-header border-bottom d-flex py-3">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <small class="page-pretitle">Gestión · Productos</small>
                <h1 class="page-title">Nuevo producto</h1>
            </div>
            <div class="col-auto">
                <a class="btn btn-white" href="<?= site_url('producto') ?>"><i class="fa fa-arrow-left me-2"></i>Volver</a>
            </div>
        </div>
    </div>
</div>

<div class="body d-flex py-lg-4 py-3">
    <div class="container-fluid">
        <form action="<?= site_url('producto/guardar_producto') ?>" method="POST" enctype="multipart/form-data" class="row g-4 justify-content-center" novalidate>
            <?= csrf_field() ?>
            <div class="col-xl-5 col-lg-6">
                <div class="card h-100">
                    <div class="card-header py-3"><i class="fa fa-picture-o me-2 text-danger"></i>Foto del plato</div>
                    <div class="card-body">
                        <label class="dropzone<?= isset($error_subida) ? ' border-danger' : '' ?>">
                            <input id="product_image" name="product_image" type="file" accept="image/*">
                            <span class="dz-hint">
                                <i class="fa fa-cloud-upload d-block mb-2"></i>
                                <strong class="d-block text-body">Arrastra una imagen o haz clic</strong>
                                <small class="text-muted">JPG, PNG o GIF · máx. 2 MB · hasta 1024×768 px</small>
                            </span>
                        </label>
                        <?php if (isset($error_subida)): ?><div class="invalid-feedback d-block mt-2"><?= $error_subida ?></div><?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-xl-5 col-lg-6">
                <div class="card h-100">
                    <div class="card-header py-3"><i class="fa fa-info-circle me-2 text-danger"></i>Datos del producto</div>
                    <div class="card-body d-flex flex-column gap-3">
                        <div>
                            <label class="form-label" for="product_name">Nombre</label>
                            <input class="form-control<?= $invalid($error_name ?? $name_repetido ?? null) ?>" id="product_name" name="product_name" type="text" autocomplete="off"
                                   placeholder="Ej. Lomo saltado" value="<?= esc($product_name ?? '', 'attr') ?>">
                            <div class="invalid-feedback"><?= esc($error_name ?? $name_repetido ?? '') ?></div>
                        </div>
                        <div>
                            <label class="form-label" for="product_description">Descripción</label>
                            <textarea class="form-control<?= $invalid($error_description ?? null) ?>" id="product_description" name="product_description" rows="4"
                                      placeholder="Ingredientes, porción, acompañamientos…"><?= esc($product_description ?? '') ?></textarea>
                            <div class="invalid-feedback"><?= esc($error_description ?? '') ?></div>
                        </div>
                        <div>
                            <label class="form-label" for="category">Categoría</label>
                            <select class="form-select<?= $invalid($error_category ?? null) ?>" id="category" name="category">
                                <option value="">Elige una categoría…</option>
                                <?php foreach (\App\Models\ProductModel::CATEGORIAS as $valor => $nombre): ?>
                                    <option value="<?= esc($valor, 'attr') ?>"<?= ($category ?? '') === $valor ? ' selected' : '' ?>><?= esc($nombre) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback"><?= esc($error_category ?? '') ?></div>
                        </div>
                        <div>
                            <label class="form-label" for="product_price">Precio</label>
                            <div class="input-group has-validation">
                                <span class="input-group-text fw-bold">S/</span>
                                <input class="form-control<?= $invalid($error_price ?? null) ?>" id="product_price" name="product_price" type="text" inputmode="decimal" autocomplete="off"
                                       placeholder="0.00" onkeypress="return isNumberKey(event)" value="<?= esc($product_price ?? '', 'attr') ?>">
                                <div class="invalid-feedback"><?= esc($error_price ?? '') ?></div>
                            </div>
                        </div>
                        <div class="mt-auto d-flex gap-2 justify-content-end pt-2">
                            <a class="btn btn-white" href="<?= site_url('producto') ?>">Cancelar</a>
                            <button class="btn btn-primary px-4" type="submit"><i class="fa fa-check me-2"></i>Guardar producto</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
