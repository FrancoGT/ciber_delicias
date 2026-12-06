<div class="body-header border-bottom d-flex py-3">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <small class="page-pretitle">Pedidos</small>
                <h1 class="page-title">Mi carrito</h1>
            </div>
            <div class="col-auto">
                <a class="btn btn-white" href="<?= site_url('producto_pedir') ?>"><i class="fa fa-arrow-left me-2"></i>Seguir comprando</a>
            </div>
        </div>
    </div>
</div>

<div class="body d-flex py-lg-4 py-3">
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead><tr><th>Producto</th><th class="text-end">Precio</th><th class="text-center">Cantidad</th><th class="text-end">Subtotal</th><th></th></tr></thead>
                            <tbody id="detail_cart"><tr><td colspan="5" class="text-center text-muted py-5"><i class="fa fa-spinner fa-spin me-2"></i>Cargando…</td></tr></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card summary-card">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Resumen</h2>
                        <div class="d-flex justify-content-between text-muted mb-2"><span>Productos</span><span id="sum-items"><?= (int) $enCarrito ?></span></div>
                        <div class="d-flex justify-content-between align-items-end border-top pt-3 mb-4">
                            <span class="fw-bold">Total a pagar</span>
                            <span class="total" id="sum-total">S/ 0.00</span>
                        </div>
                        <form action="<?= site_url('producto_pedir/realizar_compra') ?>" method="POST">
                            <?= csrf_field() ?>
                            <button class="btn btn-primary w-100 py-2" type="submit" id="btn-confirmar" <?= $enCarrito ? '' : 'disabled' ?>>
                                <i class="fa fa-check me-2"></i>Confirmar pedido
                            </button>
                        </form>
                        <p class="small text-muted mt-3 mb-0"><i class="fa fa-info-circle me-1"></i>El restaurante confirmará tu pedido y te contactará por teléfono.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function pintarCarrito(html, xhr) {
        var n = +xhr.getResponseHeader('X-Cart-Count'), total = xhr.getResponseHeader('X-Cart-Total') || '0.00';
        $('#detail_cart').html(html);
        $('#sum-items').text(n);
        $('#sum-total').text('S/ ' + total);
        $('.js-cart-count').text(n).prop('hidden', !n);
        $('#btn-confirmar').prop('disabled', !n);
    }
    $.get('<?= site_url('producto_pedir/load_cart') ?>', function (html, _, xhr) { pintarCarrito(html, xhr); });
    $(document).on('click', '.romove_cart', function () {
        $.post('<?= site_url('producto_pedir/delete_cart') ?>', { row_id: this.id }, function (html, _, xhr) {
            pintarCarrito(html, xhr); toast('success', 'Producto quitado');
        });
    });
</script>
