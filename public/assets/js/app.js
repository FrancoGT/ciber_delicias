/* Ciber Delicias — comportamiento común (requiere libscripts.bundle.js: jQuery + Bootstrap 5) */
(function ($) {
    'use strict';

    var csrfMeta = document.querySelector('meta[name="csrf-header"]');
    var csrf = csrfMeta ? { header: csrfMeta.content, name: csrfMeta.dataset.name, hash: csrfMeta.dataset.hash } : null;

    // CodeIgniter 4: token CSRF en todas las peticiones AJAX de jQuery.
    if (csrf) {
        var headers = {}; headers[csrf.header] = csrf.hash;
        $.ajaxSetup({ headers: headers });
    }

    // Envía un POST con CSRF (cerrar sesión, dar de baja, recuperar).
    window.postTo = function (url) {
        var f = document.createElement('form');
        f.method = 'POST'; f.action = url;
        if (csrf) {
            var i = document.createElement('input');
            i.type = 'hidden'; i.name = csrf.name; i.value = csrf.hash; f.appendChild(i);
        }
        document.body.appendChild(f); f.submit();
    };

    // Confirmación con SweetAlert2 antes de un POST.
    // <button data-confirm-post="url" data-title="..." data-text="..." data-ok="...">
    $(document).on('click', '[data-confirm-post]', function () {
        var $b = $(this);
        Swal.fire({
            title: $b.data('title') || '¿Confirmar?',
            text: $b.data('text') || '',
            icon: $b.data('icon') || 'warning',
            showCancelButton: true,
            confirmButtonText: $b.data('ok') || 'Sí, continuar',
            cancelButtonText: 'Cancelar',
            reverseButtons: true,
            focusCancel: true
        }).then(function (r) { if (r.isConfirmed) { window.postTo($b.data('confirm-post')); } });
    });

    // Menú lateral en pantallas pequeñas.
    $(document).on('click', '.menu-toggle', function (e) {
        e.preventDefault();
        $('.sidebar').toggleClass('open');
    });

    // Solo números y punto decimal (precio).
    window.isNumberKey = function (evt) {
        var c = evt.which || evt.keyCode;
        return !(c !== 46 && c > 31 && (c < 48 || c > 57));
    };

    // Filtro en vivo de tarjetas: <input data-filter="#grid"> y tarjetas con data-search.
    $(document).on('input', '[data-filter]', function () {
        var q = this.value.toLowerCase().trim();
        var $grid = $(this.dataset.filter), visible = 0;
        $grid.children('[data-search]').each(function () {
            var show = this.dataset.search.toLowerCase().indexOf(q) !== -1;
            this.classList.toggle('d-none', !show);
            if (show) { visible++; }
        });
        $($grid.data('empty')).toggleClass('d-none', visible !== 0);
    });

    // Selector de cantidad (+ / −).
    $(document).on('click', '.qty-stepper button', function () {
        var $in = $(this).siblings('input'), v = parseInt($in.val(), 10) || 1;
        v += $(this).data('step');
        $in.val(Math.min(99, Math.max(1, v)));
    });

    // Vista previa de imagen en la zona de carga.
    $(document).on('change', '.dropzone input[type=file]', function () {
        var $z = $(this).closest('.dropzone'), file = this.files && this.files[0];
        $z.find('img').remove();
        if (file && file.type.indexOf('image/') === 0) {
            var img = document.createElement('img');
            img.src = URL.createObjectURL(file); img.alt = 'Vista previa';
            $z.append(img);
        }
    }).on('dragover dragenter', '.dropzone', function () { $(this).addClass('dragover'); })
      .on('dragleave drop', '.dropzone', function () { $(this).removeClass('dragover'); });

    // DataTables en español por defecto.
    if ($.fn.dataTable) {
        $.extend(true, $.fn.dataTable.defaults, {
            language: {
                search: '', searchPlaceholder: 'Buscar…',
                lengthMenu: 'Mostrar _MENU_',
                info: 'Mostrando _START_–_END_ de _TOTAL_',
                infoEmpty: 'Sin registros', infoFiltered: '(de _MAX_)',
                zeroRecords: 'No se encontraron resultados', emptyTable: 'No hay registros',
                loadingRecords: 'Cargando…',
                paginate: { first: 'Primero', last: 'Último', next: '›', previous: '‹' }
            }
        });
    }

    // Carrusel de fondos: <div data-slideshow data-interval="5000"> con hijos .slide.
    // En el contenedor padre: indicadores [data-slide-to], etiqueta [data-slide-label] y botón [data-slide-pause].
    // Con "movimiento reducido" sigue cambiando (fundido, sin zoom) cada 8 s como mínimo.
    window.initSlideshow = function (box) {
        var $scope = $(box).parent(), slides = box.querySelectorAll('.slide');
        var dots = $scope.find('[data-slide-to]'), label = $scope.find('[data-slide-label]'), pauseBtn = $scope.find('[data-slide-pause]');
        var reduced = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
        var ms = Math.max(+box.dataset.interval || 5000, reduced ? 8000 : 0);
        var i = 0, timer = null, hover = false, paused = false;
        if (slides.length < 2) { return; }

        function go(n) {
            slides[i].classList.remove('show');
            i = (n + slides.length) % slides.length;
            slides[i].style.animation = 'none'; void slides[i].offsetWidth; slides[i].style.animation = ''; // reinicia el zoom
            slides[i].classList.add('show');
            dots.removeClass('active').attr('aria-selected', 'false').eq(i).addClass('active').attr('aria-selected', 'true');
            if (label.length) {
                var $l = label.closest('.hero-label').addClass('changing');
                setTimeout(function () { label.text(slides[i].dataset.label || ''); $l.removeClass('changing'); }, 250);
            }
        }
        function sync() {
            var run = !paused && !hover && !document.hidden;
            if (run && !timer) { timer = setInterval(function () { go(i + 1); }, ms); }
            if (!run && timer) { clearInterval(timer); timer = null; }
        }
        dots.on('click', function () { go(+this.dataset.slideTo); clearInterval(timer); timer = null; sync(); });
        pauseBtn.on('click', function () {
            paused = !paused;
            $(this).attr('aria-pressed', paused).attr('aria-label', paused ? 'Reanudar el cambio de fondos' : 'Pausar el cambio de fondos')
                .find('.fa').toggleClass('fa-pause', !paused).toggleClass('fa-play', paused);
            sync();
        });
        $scope.on('mouseenter', function () { hover = true; sync(); }).on('mouseleave', function () { hover = false; sync(); });
        document.addEventListener('visibilitychange', sync);
        sync();
    };
    $(function () { $('[data-slideshow]').each(function () { window.initSlideshow(this); }); });

    // Toast de SweetAlert2 reutilizable.
    window.toast = function (icon, title) {
        return Swal.fire({ toast: true, position: 'top-end', icon: icon, title: title, showConfirmButton: false, timer: 2200, timerProgressBar: true });
    };
})(jQuery);
