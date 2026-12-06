<div class="body-header border-bottom d-flex py-3">
    <div class="container-fluid">
        <div class="row align-items-center g-2">
            <div class="col">
                <small class="page-pretitle">Nuestra carta</small>
                <h1 class="page-title">Hacer pedido</h1>
            </div>
            <div class="col-md-auto d-flex gap-2 flex-wrap">
                <div class="search-box"><i class="fa fa-search"></i>
                    <input type="search" class="form-control" placeholder="¿Qué se te antoja?" data-filter="#grid-carta" aria-label="Buscar en la carta">
                </div>
                <a class="btn btn-primary lift" href="<?= site_url('cart') ?>"><i class="fa fa-shopping-basket me-2"></i>Ir al carrito</a>
            </div>
        </div>
    </div>
</div>

<div class="body d-flex py-lg-4 py-3">
    <div class="container-fluid">
        <?php if ($productos === []): ?>
            <div class="card"><div class="empty-state">
                <div class="icon"><i class="fa fa-cutlery"></i></div>
                <p class="mb-0">Por ahora no hay productos disponibles. ¡Vuelve pronto!</p>
            </div></div>
        <?php else: ?>
            <div class="row g-3" id="grid-carta" data-empty="#sin-resultados">
                <?php foreach ($productos as $p): $pid = (int) $p->product_id; ?>
                    <div class="col-xxl-3 col-xl-4 col-md-6" data-search="<?= esc($p->product_name . ' ' . $p->product_description . ' ' . (\App\Models\ProductModel::CATEGORIAS[$p->category] ?? ''), 'attr') ?>">
                        <div class="card product-card lift">
                            <div class="thumb">
                                <img src="<?= esc(base_url('assets/images/' . $p->product_image), 'attr') ?>" alt="<?= esc($p->product_name, 'attr') ?>" loading="lazy">
                                <span class="price-tag">S/ <?= number_format((float) $p->product_price, 2) ?></span>
                            </div>
                            <div class="card-body">
                                <span class="cat-chip cat-<?= esc($p->category, 'attr') ?>"><?= esc(\App\Models\ProductModel::CATEGORIAS[$p->category] ?? $p->category) ?></span>
                                <h3 class="title"><?= esc($p->product_name) ?></h3>
                                <p class="desc mb-2"><?= esc($p->product_description) ?></p>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="qty-stepper">
                                        <button type="button" data-step="-1" aria-label="Quitar uno">−</button>
                                        <input type="number" min="1" max="99" value="1" id="qty-<?= $pid ?>" aria-label="Cantidad">
                                        <button type="button" data-step="1" aria-label="Agregar uno">+</button>
                                    </div>
                                    <button type="button" class="btn btn-primary flex-grow-1 add_cart" data-productid="<?= $pid ?>" data-name="<?= esc($p->product_name, 'attr') ?>">
                                        <i class="fa fa-cart-plus me-1"></i>Agregar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div id="sin-resultados" class="card d-none"><div class="empty-state">
                <div class="icon"><i class="fa fa-search"></i></div><p class="mb-0">No encontramos ese plato en la carta.</p>
            </div></div>
        <?php endif; ?>
    </div>
</div>
<script>
    $(document).on('click', '.add_cart', function () {
        var $b = $(this), id = $b.data('productid'), qty = $('#qty-' + id).val();
        $b.prop('disabled', true);
        $.ajax({
            url: '<?= site_url('producto_pedir/add_to_cart') ?>',
            method: 'POST',
            data: { product_id: id, quantity: qty },
            success: function (_, __, xhr) {
                var n = xhr.getResponseHeader('X-Cart-Count');
                $('.js-cart-count').text(n).prop('hidden', !+n);
                toast('success', qty + ' × ' + $b.data('name') + ' al carrito');
                $('#qty-' + id).val(1);
            },
            error: function () { Swal.fire({ icon: 'error', title: 'No se pudo agregar', text: 'Recarga la página e inténtalo de nuevo.' }); },
            complete: function () { $b.prop('disabled', false); }
        });
    });
</script>
