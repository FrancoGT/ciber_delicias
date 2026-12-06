<?php if ($items === []): ?>
    <div class="pedido-vacio text-center text-muted py-4">
        <i class="fa fa-shopping-basket fa-2x d-block mb-2"></i>
        Aún no elegiste nada.<br><small>Agrega platos desde el catálogo.</small>
    </div>
<?php else: ?>
    <ul class="list-unstyled pedido-items mb-0">
        <?php foreach ($items as $item): ?>
            <li class="d-flex align-items-start gap-2 py-2">
                <span class="qty"><?= (int) $item['qty'] ?>×</span>
                <div class="flex-grow-1 min-w-0">
                    <div class="fw-bold text-truncate"><?= esc($item['name']) ?></div>
                    <small class="text-muted">S/ <?= number_format($item['price'], 2) ?> c/u</small>
                </div>
                <span class="fw-bold text-nowrap">S/ <?= number_format($item['subtotal'], 2) ?></span>
                <button type="button" class="btn btn-sm btn-link text-danger p-0 ms-1 js-quitar" data-row="<?= esc($item['rowid'], 'attr') ?>"
                        title="Quitar" aria-label="Quitar <?= esc($item['name'], 'attr') ?>"><i class="fa fa-times"></i></button>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
