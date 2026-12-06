<?php
$fotos = ['burger.jpg', 'otto.jpg', 'chicken-mcbites.jpg', 'polloreal.jpg', 'pizzahut.jpg', 'chilis.jpg', 'KFC.jpg'];
$errors = session()->getFlashdata('errors') ?? [];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="theme-color" content="#B81417">
    <title>Iniciar sesión · Ciber Delicias</title>
    <link rel="icon" type="image/png" href="<?= base_url('favicon.png') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('assets/img/apple-touch-icon.png') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/alui/css/al.style.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body class="theme-delicias">

<main class="auth-page container-fluid">
    <div class="row">
        <!-- Lado visual -->
        <section class="col-lg-7 auth-visual p-0" aria-label="Ciber Delicias">
            <?php foreach ($fotos as $i => $foto): ?>
                <div class="slide<?= $i === 0 ? ' show' : '' ?>" style="background-image:url('<?= base_url('assets/img/' . $foto) ?>')"></div>
            <?php endforeach; ?>
            <div class="content">
                <div class="d-flex align-items-center gap-2 fw-bold">
                    <img src="<?= base_url('assets/img/brand-mark.png') ?>" width="34" height="34" alt="">
                    <span class="fs-5">Ciber Delicias Express</span>
                </div>
                <div class="my-5">
                    <h1 class="mb-3">Tus restaurantes favoritos,<br>a un clic.</h1>
                    <p class="mb-4">Pide de forma segura, confiable y al instante. El restaurante confirma tu pedido y tú solo esperas.</p>
                    <div class="feature"><i class="fa fa-cutlery"></i>Carta actualizada de cada restaurante</div>
                    <div class="feature"><i class="fa fa-shopping-basket"></i>Arma tu pedido en segundos</div>
                    <div class="feature"><i class="fa fa-check"></i>Confirmación directa del restaurante</div>
                </div>
                <small class="opacity-75">Arequipa · Perú</small>
            </div>
        </section>

        <!-- Formulario -->
        <section class="col-lg-5 d-flex align-items-center justify-content-center py-5 px-3">
            <div class="card auth-card">
                <img class="logo" src="<?= base_url('assets/img/ciber_delicias_logo.png') ?>" alt="Ciber Delicias — te conoce bien">
                <h2 class="h4 text-center mb-1">Iniciar sesión</h2>
                <p class="text-center text-muted mb-4">Ingresa con tu usuario para continuar</p>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger d-flex gap-2 align-items-start" role="alert">
                        <i class="fa fa-exclamation-circle mt-1"></i><span><?= esc(session()->getFlashdata('error')) ?></span>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= site_url('login') ?>" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="username">Usuario</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="fa fa-user fa-fw"></i></span>
                            <input type="text" class="form-control form-control-lg<?= isset($errors['username']) ? ' is-invalid' : '' ?>" id="username" name="username"
                                   value="<?= esc(old('username') ?? '', 'attr') ?>" placeholder="Tu usuario" autocomplete="username" autofocus>
                            <div class="invalid-feedback"><?= esc($errors['username'] ?? '') ?></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="password">Contraseña</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="fa fa-lock fa-fw"></i></span>
                            <input type="password" class="form-control form-control-lg<?= isset($errors['password']) ? ' is-invalid' : '' ?>" id="password" name="password"
                                   placeholder="••••••••" autocomplete="current-password">
                            <button class="btn btn-white" type="button" id="ver-clave" aria-label="Mostrar contraseña"><i class="fa fa-eye"></i></button>
                            <div class="invalid-feedback"><?= esc($errors['password'] ?? '') ?></div>
                        </div>
                    </div>
                    <button class="btn btn-primary btn-lg w-100 lift" type="submit">Ingresar <i class="fa fa-arrow-right ms-2"></i></button>
                </form>
                <p class="text-center small text-muted mt-4 mb-0"><a href="#nosotros">Conoce más sobre nosotros</a></p>
            </div>
        </section>
    </div>
</main>

<!-- Sobre nosotros -->
<section id="nosotros" class="about-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <small class="page-pretitle">Sobre nosotros</small>
            <h2 class="mt-1">Ciber Delicias Express</h2>
        </div>
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="card lift">
                    <div class="card-body p-4">
                        <div class="stat-card tone-red mb-3"><span class="stat-icon"><i class="fa fa-flag"></i></span></div>
                        <h3 class="h5">Misión</h3>
                        <p class="text-muted mb-0">Ser un e-commerce que facilite y optimice la información actualizada de una variedad de restaurantes, para realizar pedidos seguros, confiables y eficientes al instante, con tan solo un clic. Beneficiamos tanto al restaurante como al cliente asegurando la entrega de sus productos según la confirmación del restaurante.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card lift">
                    <div class="card-body p-4">
                        <div class="stat-card tone-amber mb-3"><span class="stat-icon"><i class="fa fa-eye"></i></span></div>
                        <h3 class="h5">Visión</h3>
                        <p class="text-muted mb-0">Ser una herramienta confiable y eficiente para realizar pedidos y consultar información de los restaurantes que prefieras, asegurándonos de satisfacer tus necesidades.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-4 align-items-center">
            <div class="col-lg-5">
                <h3 class="h5"><i class="fa fa-map-marker text-danger me-2"></i>¿Dónde estamos?</h3>
                <p class="text-muted">Arequipa, Perú.</p>
                <img class="img-fluid rounded-3 shadow-sm" src="<?= base_url('assets/img/ciberUbi.jpg') ?>" alt="Ubicación de Ciber Delicias">
            </div>
            <div class="col-lg-7">
                <iframe class="map-frame" title="Mapa de ubicación" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        src="https://www.google.com/maps/embed?pb=!1m17!1m8!1m3!1d1913.7449747042094!2d-71.50627849079713!3d-16.39992478347109!3m2!1i1024!2i768!4f13.1!4m6!3e6!4m0!4m3!3m2!1d-16.400192399999998!2d-71.5064984!5e0!3m2!1ses-419!2spe!4v1480487576293"></iframe>
            </div>
        </div>
    </div>
</section>
<footer class="py-4 text-center small" style="background:var(--cd-charcoal);color:#C9BDB7">
    © <?= date('Y') ?> Ciber Delicias Express · Arequipa, Perú · Programadores Raros
</footer>

<script>
    // Carrusel de fotos con fundido.
    (function () {
        var slides = document.querySelectorAll('.auth-visual .slide'), i = 0;
        if (slides.length < 2) { return; }
        // Con "movimiento reducido" se mantiene el fundido, sin zoom, y más lento.
        var reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
        setInterval(function () {
            slides[i].classList.remove('show');
            i = (i + 1) % slides.length;
            slides[i].classList.add('show');
        }, reduced ? 8000 : 5000);
    })();
    document.getElementById('ver-clave').addEventListener('click', function () {
        var p = document.getElementById('password'), ver = p.type === 'password';
        p.type = ver ? 'text' : 'password';
        this.innerHTML = ver ? '<i class="fa fa-eye-slash"></i>' : '<i class="fa fa-eye"></i>';
        this.setAttribute('aria-label', ver ? 'Ocultar contraseña' : 'Mostrar contraseña');
    });
</script>
</body>
</html>
