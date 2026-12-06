<?php if ($items === []): ?>
    <tr>
        <td colspan="5">
            <div class="empty-state">
                <div class="icon"><i class="fa fa-shopping-basket"></i></div>
                <h2 class="h5 text-body">Tu carrito está vacío</h2>
                <p>Agrega algo rico desde la carta.</p>
                <a href="<?= site_url('producto_pedir') ?>" class="btn btn-primary"><i class="fa fa-cutlery me-2"></i>Ver la carta</a>
            </div>
        </td>
    </tr>
<?php else: foreach ($items as $item): ?>
    <tr>
        <td class="fw-bold"><?= esc($item['name']) ?></td>
        <td class="text-end text-muted">S/ <?= number_format($item['price'], 2) ?></td>
        <td class="text-center"><span class="badge bg-light text-dark border fs-6"><?= (int) $item['qty'] ?></span></td>
        <td class="text-end fw-bold">S/ <?= number_format($item['subtotal'], 2) ?></td>
        <td class="text-end">
            <button type="button" id="<?= esc($item['rowid'], 'attr') ?>" class="romove_cart btn btn-sm btn-outline-danger" title="Quitar del carrito" aria-label="Quitar <?= esc($item['name'], 'attr') ?>">
                <i class="fa fa-trash"></i>
            </button>
        </td>
    </tr>
<?php endforeach; ?>
<?php endif; ?>
