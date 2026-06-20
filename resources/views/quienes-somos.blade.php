<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiénes Somos - Inversiones Hasbun</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo 1.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo 1.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ secure_asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ secure_asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ secure_asset('css/somos.css') }}">
</head>

<body class="about-page">
    @include('partials.navbar')

    <main>
        <section class="about-hero">
            <div class="about-hero-content">
                <span>QUIÉNES SOMOS</span>
                <h1>CONOCE NUESTRA HISTORIA<br>Y LO QUE HACEMOS</h1>
                <p>
                    Somos una empresa comprometida con brindar soluciones tecnológicas de calidad,
                    ofreciendo productos y servicios que mejoran la productividad, seguridad y
                    conectividad de nuestros clientes.
                </p>
            </div>
        </section>

        <section class="about-history">
            <div class="history-photo">
                <img src="{{ asset('images/tienda.jpg') }}" alt="Tienda de Inversiones Hasbun">
            </div>

            <div class="history-copy">
                <h2>NUESTRA <span>HISTORIA</span></h2>
                <p>
                    Inversiones Hasbun inició sus actividades con el objetivo de brindar soluciones
                    tecnológicas confiables y de calidad en la provincia de Sicuani - Cusco.
                </p>
                <p>
                    Con esfuerzo, compromiso y dedicación, hemos crecido junto a nuestros clientes,
                    ofreciendo productos de las mejores marcas y servicios técnicos especializados.
                </p>

                <div class="years-box">
                    <span class="material-symbols-outlined">calendar_month</span>
                    <div>
                        <h3>Más de 10 años</h3>
                        <p>brindando soluciones tecnológicas</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="mission-vision">
            <div class="mv-item">
                <span class="material-symbols-outlined">track_changes</span>
                <div>
                    <h3>MISIÓN</h3>
                    <p>
                        Brindar productos y servicios tecnológicos de calidad, con un soporte técnico
                        eficiente y atención personalizada, satisfaciendo las necesidades de nuestros clientes.
                    </p>
                </div>
            </div>

            <div class="mv-divider"></div>

            <div class="mv-item">
                <span class="material-symbols-outlined">visibility</span>
                <div>
                    <h3>VISIÓN</h3>
                    <p>
                        Ser una empresa líder en tecnología y servicios informáticos en la región,
                        reconocida por la calidad de nuestros productos, la excelencia en la atención
                        y la confianza de nuestros clientes.
                    </p>
                </div>
            </div>
        </section>

        <section class="what-we-do">
            <div class="about-title">
                <h2>¿QUÉ <span>HACEMOS?</span></h2>
                <div class="line"></div>
            </div>

            <div class="about-service-grid">
                <article>
                    <span class="material-symbols-outlined">laptop_mac</span>
                    <h3>VENTA DE EQUIPOS</h3>
                    <p>Computadoras, laptops y accesorios de las mejores marcas.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">videocam</span>
                    <h3>CÁMARAS DE SEGURIDAD</h3>
                    <p>Instalación de sistemas de videovigilancia para hogares y negocios.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">construction</span>
                    <h3>SERVICIO TÉCNICO</h3>
                    <p>Mantenimiento y reparación de computadoras, impresoras y más.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">wifi</span>
                    <h3>REDES Y CONECTIVIDAD</h3>
                    <p>Instalación y configuración de redes cableadas e inalámbricas.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">print</span>
                    <h3>IMPRESIÓN</h3>
                    <p>Venta de impresoras, tintas, tóner y suministros.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">headset_mic</span>
                    <h3>SOPORTE TÉCNICO</h3>
                    <p>Asesoría y soporte técnico especializado para nuestros clientes.</p>
                </article>
            </div>
        </section>

        <section class="why-choose">
            <div class="about-title dark">
                <h2>¿POR QUÉ <span>ELEGIRNOS?</span></h2>
                <div class="line"></div>
            </div>

            <div class="why-grid">
                <article>
                    <span class="material-symbols-outlined">check_circle</span>
                    <h3>ATENCIÓN PERSONALIZADA</h3>
                    <p>Nos adaptamos a las necesidades de cada cliente.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">check_circle</span>
                    <h3>PRODUCTOS DE CALIDAD</h3>
                    <p>Trabajamos con marcas líderes del mercado.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">check_circle</span>
                    <h3>GARANTÍA EN SERVICIOS</h3>
                    <p>Brindamos garantía en todos nuestros trabajos.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">check_circle</span>
                    <h3>SOPORTE TÉCNICO PROFESIONAL</h3>
                    <p>Contamos con técnicos especializados y capacitados.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">check_circle</span>
                    <h3>EXPERIENCIA Y CONFIANZA</h3>
                    <p>Más de 10 años ofreciendo soluciones tecnológicas.</p>
                </article>

                <article>
                    <span class="material-symbols-outlined">check_circle</span>
                    <h3>ATENCIÓN RÁPIDA Y EFICIENTE</h3>
                    <p>Respondemos con rapidez y eficiencia a cada solicitud.</p>
                </article>
            </div>
        </section>

        <section class="about-brands">
            <div class="about-title">
                <h2>MARCAS QUE <span>TRABAJAMOS</span></h2>
                <div class="line"></div>
            </div>

            <div class="brand-grid">
                <div><img src="{{ asset('images/marcas/hp.png') }}" alt="HP"></div>
                <div><img src="{{ asset('images/marcas/dell.png') }}" alt="Dell"></div>
                <div><img src="{{ asset('images/marcas/lenovo.png') }}" alt="Lenovo"></div>
                <div><img src="{{ asset('images/marcas/epson.png') }}" alt="Epson"></div>
                <div><img src="{{ asset('images/marcas/tplink.png') }}" alt="TP-Link"></div>
                <div><img src="{{ asset('images/marcas/intel.png') }}" alt="Intel"></div>
            </div>
        </section>
    </main>

    @include('partials.footer')
</body>

</html>
