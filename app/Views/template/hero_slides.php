<?php
/**
 * Fondo animado del banner de Inicio: fotos que se alternan con fundido y zoom lento.
 * Se activa desde app.js con [data-slideshow]. Uso: <?= view('template/hero_slides') ?>
 */
$slides = [
    ['burger.jpg',          'Hamburguesas'],
    ['otto.jpg',            'Parrillas'],
    ['chicken-mcbites.jpg', 'Pollo crujiente'],
    ['polloreal.jpg',       'Pollo a la brasa'],
    ['pizzahut.jpg',        'Pizzas'],
    ['chilis.jpg',          'Piqueos'],
    ['KFC.jpg',             'Pollo frito'],
];
?>
<div class="hero-bg" data-slideshow data-interval="5000" aria-hidden="true">
    <?php foreach ($slides as $i => [$foto, $etiqueta]): ?>
        <div class="slide<?= $i === 0 ? ' show' : '' ?>" data-label="<?= esc($etiqueta, 'attr') ?>"
             style="background-image:url('<?= base_url('assets/img/' . $foto) ?>')"></div>
    <?php endforeach; ?>
</div>
<div class="hero-overlay"></div>
<div class="hero-controls">
    <span class="hero-label"><i class="fa fa-cutlery me-1"></i><span data-slide-label><?= esc($slides[0][1]) ?></span></span>
    <div class="hero-dots" role="tablist" aria-label="Cambiar imagen de fondo">
        <?php foreach ($slides as $i => [, $etiqueta]): ?>
            <button type="button" class="<?= $i === 0 ? 'active' : '' ?>" data-slide-to="<?= $i ?>"
                    aria-label="<?= esc($etiqueta, 'attr') ?>"></button>
        <?php endforeach; ?>
        <button type="button" class="hero-pause" data-slide-pause aria-label="Pausar el cambio de fondos" aria-pressed="false"><i class="fa fa-pause"></i></button>
    </div>
</div>
