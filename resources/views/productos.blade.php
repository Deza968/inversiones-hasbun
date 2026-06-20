<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - Inversiones Hasbun</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo 1.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo 1.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ secure_asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ secure_asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ secure_asset('css/productos.css') }}">
</head>

<body class="products-page">
    @include('partials.navbar')

    <main>
        <section class="products-hero">
            <div class="products-hero-copy">
                <span>NUESTROS PRODUCTOS</span>
                <h1>ENCUENTRA EL EQUIPO<br>IDEAL PARA TI</h1>
                <p>Tecnología de calidad para cada necesidad y presupuesto.</p>

                <div class="products-hero-actions">
                    <a href="#catalogo" class="catalog-btn">
                        VER CATÁLOGO
                        <span class="material-symbols-outlined">shopping_bag</span>
                    </a>
                    <a href="https://wa.me/51984110445" class="write-btn" target="_blank" rel="noopener noreferrer">
                        ESCRÍBENOS
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            <div class="product-slider" data-product-slider>
                <button class="slider-btn prev" type="button" data-slider-prev aria-label="Producto anterior">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <div class="slider-track" data-slider-track>
                    @foreach ($featuredProducts as $index => $product)
                        <article class="slider-slide {{ $index === 0 ? 'active' : '' }}">
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                            <div>
                                <span>{{ $product->badge ?? $product->category }}</span>
                                <h2>{{ $product->name }}</h2>
                                <p>{{ $product->description }}</p>
                                <strong>S/ {{ number_format($product->price, 2) }}</strong>
                            </div>
                        </article>
                    @endforeach
                </div>

                <button class="slider-btn next" type="button" data-slider-next aria-label="Siguiente producto">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>

                <div class="slider-dots" data-slider-dots>
                    @foreach ($featuredProducts as $index => $product)
                        <button type="button" class="{{ $index === 0 ? 'active' : '' }}" data-slide-to="{{ $index }}" aria-label="Ver {{ $product->name }}"></button>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="need-section">
            <div class="products-title">
                <h2>ELIGE SEGÚN <span>TU NECESIDAD</span></h2>
                <div class="line"></div>
            </div>

            <div class="need-grid">
                <article>
                    <span class="material-symbols-outlined">school</span>
                    <h3>PARA ESTUDIAR</h3>
                    <p>Laptops ideales para clases, tareas y trabajos.</p>
                </article>
                <article>
                    <span class="material-symbols-outlined">business_center</span>
                    <h3>PARA OFICINA</h3>
                    <p>Equipos confiables para trabajo y productividad.</p>
                </article>
                <article>
                    <span class="material-symbols-outlined">sports_esports</span>
                    <h3>ZONA GAMER</h3>
                    <p>PCs y laptops potentes para gamers exigentes.</p>
                </article>
                <article>
                    <span class="material-symbols-outlined">design_services</span>
                    <h3>PARA DISEÑO</h3>
                    <p>Rendimiento superior para edición y CAD.</p>
                </article>
                <article>
                    <span class="material-symbols-outlined">movie</span>
                    <h3>ENTRETENIMIENTO</h3>
                    <p>Equipos perfectos para películas y series.</p>
                </article>
                <article>
                    <span class="material-symbols-outlined">health_and_safety</span>
                    <h3>SEGURIDAD</h3>
                    <p>Cámaras, DVR y alarmas para tu seguridad.</p>
                </article>
                <article>
                    <span class="material-symbols-outlined">print</span>
                    <h3>IMPRESORAS Y ACCESORIOS</h3>
                    <p>Impresoras, tintas, tóner y accesorios originales.</p>
                </article>
            </div>
        </section>

        <section id="catalogo" class="catalog-section">
            <aside class="catalog-filters">
                <h3><i class="fa-solid fa-filter"></i> FILTROS</h3>

                <label for="product-search">BUSCAR</label>
                <div class="search-box">
                    <input id="product-search" type="search" placeholder="Buscar producto..." data-product-search>
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>

                <h4>CATEGORÍA</h4>
                @foreach ($products->pluck('category')->unique()->values() as $category)
                    <label class="check-row">
                        <input type="checkbox" value="{{ $category }}" data-category-filter>
                        {{ $category }}
                    </label>
                @endforeach

                <h4>MARCA</h4>
                @foreach ($products->pluck('brand')->filter()->unique()->values() as $brand)
                    <label class="check-row">
                        <input type="checkbox" value="{{ $brand }}" data-brand-filter>
                        {{ $brand }}
                    </label>
                @endforeach

                <button type="button" class="clear-filters" data-clear-filters>LIMPIAR FILTROS</button>
            </aside>

            <div class="catalog-content">
                <div class="catalog-top">
                    <p>Mostrando <span data-product-count>{{ $products->count() }}</span> productos</p>
                    <label>
                        Ordenar por:
                        <select data-product-sort>
                            <option value="featured">Más vendidos</option>
                            <option value="price_asc">Menor precio</option>
                            <option value="price_desc">Mayor precio</option>
                            <option value="name">Nombre</option>
                        </select>
                    </label>
                </div>

                <div class="product-grid" data-product-grid>
                    @foreach ($products as $product)
                        <article
                            class="product-item"
                            data-name="{{ strtolower($product->name) }}"
                            data-category="{{ $product->category }}"
                            data-brand="{{ $product->brand }}"
                            data-price="{{ $product->price }}"
                            data-order="{{ $product->sort_order }}"
                        >
                            <span class="product-badge">{{ $product->badge ?? $product->category }}</span>
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                            <h3>{{ $product->name }}</h3>
                            <p>{{ $product->specs }}</p>
                            <strong>S/ {{ number_format($product->price, 2) }}</strong>
                            <div class="product-actions">
                                <a href="https://wa.me/51984110445?text=Hola,%20quiero%20consultar%20por%20{{ urlencode($product->name) }}" target="_blank" rel="noopener noreferrer">VER DETALLES</a>
                                <a href="https://wa.me/51984110445?text=Hola,%20quiero%20consultar%20por%20{{ urlencode($product->name) }}" target="_blank" rel="noopener noreferrer" aria-label="Consultar {{ $product->name }} por WhatsApp">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="whatsapp-banner">
                    <div class="whatsapp-icon">
                        <i class="fa-brands fa-whatsapp"></i>
                    </div>
                    <div>
                        <h2>¿NO ENCUENTRAS LO <span>QUE BUSCAS?</span></h2>
                        <p>Escríbenos por WhatsApp y te ayudamos a encontrar el producto ideal para ti.</p>
                    </div>
                    <a href="https://wa.me/51984110445" target="_blank" rel="noopener noreferrer">
                        CONSULTAR POR WHATSAPP
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </div>
            </div>
        </section>
    </main>

    @include('partials.footer')

    <script>
        (() => {
            const slider = document.querySelector('[data-product-slider]');
            if (slider) {
                const slides = [...slider.querySelectorAll('.slider-slide')];
                const dots = [...slider.querySelectorAll('[data-slide-to]')];
                const prev = slider.querySelector('[data-slider-prev]');
                const next = slider.querySelector('[data-slider-next]');
                let current = 0;

                const showSlide = (index) => {
                    current = (index + slides.length) % slides.length;
                    slides.forEach((slide, slideIndex) => slide.classList.toggle('active', slideIndex === current));
                    dots.forEach((dot, dotIndex) => dot.classList.toggle('active', dotIndex === current));
                };

                prev?.addEventListener('click', () => showSlide(current - 1));
                next?.addEventListener('click', () => showSlide(current + 1));
                dots.forEach((dot) => dot.addEventListener('click', () => showSlide(Number(dot.dataset.slideTo))));

                if (slides.length > 1) {
                    setInterval(() => showSlide(current + 1), 3000);
                }
            }

            const grid = document.querySelector('[data-product-grid]');
            if (!grid) return;

            const search = document.querySelector('[data-product-search]');
            const categoryFilters = [...document.querySelectorAll('[data-category-filter]')];
            const brandFilters = [...document.querySelectorAll('[data-brand-filter]')];
            const sort = document.querySelector('[data-product-sort]');
            const count = document.querySelector('[data-product-count]');
            const clear = document.querySelector('[data-clear-filters]');
            const cards = [...grid.querySelectorAll('.product-item')];

            const checkedValues = (inputs) => inputs.filter((input) => input.checked).map((input) => input.value);

            const applyFilters = () => {
                const term = (search?.value || '').trim().toLowerCase();
                const categories = checkedValues(categoryFilters);
                const brands = checkedValues(brandFilters);
                let visible = 0;

                cards.forEach((card) => {
                    const matchesSearch = !term || card.dataset.name.includes(term);
                    const matchesCategory = categories.length === 0 || categories.includes(card.dataset.category);
                    const matchesBrand = brands.length === 0 || brands.includes(card.dataset.brand);
                    const show = matchesSearch && matchesCategory && matchesBrand;

                    card.hidden = !show;
                    if (show) visible += 1;
                });

                if (count) count.textContent = visible;
            };

            const applySort = () => {
                const sorted = [...cards].sort((a, b) => {
                    if (sort?.value === 'price_asc') return Number(a.dataset.price) - Number(b.dataset.price);
                    if (sort?.value === 'price_desc') return Number(b.dataset.price) - Number(a.dataset.price);
                    if (sort?.value === 'name') return a.dataset.name.localeCompare(b.dataset.name);
                    return Number(a.dataset.order) - Number(b.dataset.order);
                });

                sorted.forEach((card) => grid.appendChild(card));
            };

            search?.addEventListener('input', applyFilters);
            [...categoryFilters, ...brandFilters].forEach((input) => input.addEventListener('change', applyFilters));
            sort?.addEventListener('change', () => {
                applySort();
                applyFilters();
            });
            clear?.addEventListener('click', () => {
                if (search) search.value = '';
                [...categoryFilters, ...brandFilters].forEach((input) => input.checked = false);
                applyFilters();
            });
        })();
    </script>
</body>

</html>
