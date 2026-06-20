<header class="navbar">
    <a href="{{ url('/') }}" class="logo" aria-label="Ir al inicio">
        <div class="logo-circle">
            <img src="{{ asset('images/logo 1.png') }}" alt="Logo de Inversiones Hasbun">
        </div>
        <span>INVERSIONES HASBUN</span>
    </a>

    <button class="menu-toggle" type="button" aria-label="Abrir menú" aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <nav class="main-nav" aria-label="Navegación principal">
        <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">INICIO</a>
        <a href="{{ url('/quienes-somos') }}" class="{{ request()->is('quienes-somos') ? 'active' : '' }}">QUIÉNES SOMOS</a>
        <a href="{{ url('/servicios') }}" class="{{ request()->is('servicios') ? 'active' : '' }}">SERVICIOS</a>
        <a href="{{ url('/productos') }}" class="{{ request()->is('productos') ? 'active' : '' }}">PRODUCTOS</a>
        <a href="{{ url('/contacto') }}" class="{{ request()->is('contacto') ? 'active' : '' }}">CONTACTO</a>
        <a href="https://wa.me/51984110445" class="mobile-contact-link" target="_blank" rel="noopener noreferrer">
            <i class="fa-brands fa-whatsapp"></i>
            CONTÁCTANOS
        </a>
    </nav>

    <a href="https://wa.me/51984110445" class="btn-contacto" target="_blank" rel="noopener noreferrer">
        <i class="fa-brands fa-whatsapp"></i>
        CONTÁCTANOS
    </a>
</header>

<script>
    (() => {
        const navbar = document.querySelector('.navbar');
        const toggle = document.querySelector('.menu-toggle');

        if (!navbar || !toggle) {
            return;
        }

        toggle.addEventListener('click', () => {
            const isOpen = navbar.classList.toggle('menu-open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        navbar.querySelectorAll('.main-nav a').forEach((link) => {
            link.addEventListener('click', () => {
                navbar.classList.remove('menu-open');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    })();
</script>
