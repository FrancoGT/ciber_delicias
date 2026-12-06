        <!-- Pie -->
        <div class="body-footer d-flex">
            <div class="container-fluid">
                <div class="card mb-3 border-0 bg-transparent">
                    <div class="card-body d-flex justify-content-between flex-wrap gap-2 text-muted small">
                        <span>© <?= date('Y') ?> Ciber Delicias Express · Arequipa, Perú</span>
                        <span>Hecho con <i class="fa fa-heart text-danger"></i> por Programadores Raros</span>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- /.main -->
</div><!-- /#layout-k -->

<?php foreach (['success' => 'success', 'error' => 'error'] as $key => $icon): if ($msg = session()->getFlashdata($key)): ?>
<script>
<?php if ($key === 'success'): ?>
    toast('success', <?= json_encode($msg, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) ?>);
<?php else: ?>
    Swal.fire({ icon: 'error', title: 'Revisa lo siguiente', text: <?= json_encode($msg, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) ?> });
<?php endif; ?>
</script>
<?php endif; endforeach; ?>
</body>
</html>
