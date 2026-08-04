@extends('layouts.public')

@section('meta_title', 'Tourup — La red comercial de agencias de turismo del Perú')
@section('meta_description', 'Publica tu agencia gratis, publica viajes, recibe oportunidades y conéctate con operadores verificados. Crece con la red comercial de turismo del Perú.')
@section('og_title', 'Tourup — La red comercial de agencias de turismo del Perú')
@section('og_description', 'Publica tu agencia gratis. Recibe oportunidades, conéctate con operadores y activa tu plataforma cuando crezcas.')

@section('content')
    {{-- Hero — split, left-aligned, asym layout --}}
    <section class="tp-hero">
        <div class="tp-container">
            <div class="tp-hero__grid">
                <div class="tp-hero__copy">
                    <span class="tp-eyebrow">La red de agencias de turismo del Perú</span>
                    <h1 class="tp-hero__title">Publica tu agencia.<br><span class="tp-title-accent">Recibe oportunidades.</span></h1>
                    <p class="tp-hero__subtitle">Únete gratis a la red comercial de agencias de turismo. Publica viajes, conéctate con operadores verificados y haz crecer tu negocio — y cuando crezcas, activa tu plataforma inteligente.</p>
                    <div class="tp-hero__actions">
                        <a href="{{ url('/contacto') }}" class="btn tp-btn--cta tp-btn--lg">
                            <span class="material-symbols-outlined">add_business</span> Publicar mi Agencia Gratis
                        </a>
                        <a href="{{ route('public.trips') }}" class="btn tp-btn--outline tp-btn--lg">
                            Explorar la Red
                        </a>
                    </div>
                    <div class="tp-hero__search">
                        <span class="material-symbols-outlined tp-hero__search-icon">search</span>
                        <form action="{{ route('public.trips') }}" method="GET" class="tp-hero__search-form">
                            <label for="tp-search" class="tp-sr-only">Buscar agencias, viajes u operadores</label>
                            <input id="tp-search" type="search" name="q" placeholder="Agencias, viajes, operadores…" class="tp-hero__search-input">
                            <button type="submit" class="tp-hero__search-btn">Buscar</button>
                        </form>
                    </div>
                </div>

                <div class="tp-hero__aside" aria-hidden="true">
                    <div class="tp-ticker">
                        <p class="tp-ticker__label">Actividad de la red</p>
                        <ul class="tp-ticker__list">
                            <li><span class="material-symbols-outlined">flight_takeoff</span> Viaje publicado — Lima → Cusco</li>
                            <li><span class="material-symbols-outlined">handshake</span> Operador conectado — Trujillo</li>
                            <li><span class="material-symbols-outlined">request_quote</span> Cotización solicitada — Arequipa</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Live network metrics --}}
    <section class="tp-metrics tp-section">
        <div class="tp-container">
            <div class="tp-metrics__bar">
                <div class="tp-metric" data-count="126">
                    <span class="tp-metric__value">0</span>
                    <span class="tp-metric__label">Agencias registradas</span>
                </div>
                <div class="tp-metric" data-count="42">
                    <span class="tp-metric__value">0</span>
                    <span class="tp-metric__label">Operadores</span>
                </div>
                <div class="tp-metric" data-count="{{ $trips->count() }}">
                    <span class="tp-metric__value">0</span>
                    <span class="tp-metric__label">Viajes publicados</span>
                </div>
                <div class="tp-metric tp-metric--pending">
                    <span class="tp-metric__value">—</span>
                    <span class="tp-metric__label">Cotizaciones este mes <span class="tp-metric__pending">por confirmar</span></span>
                </div>
                <div class="tp-metric tp-metric--pending">
                    <span class="tp-metric__value">—</span>
                    <span class="tp-metric__label">Volumen del marketplace <span class="tp-metric__pending">por confirmar</span></span>
                </div>
            </div>
            <p class="tp-metrics__note">Agencias y operadores: valores de demostración — pendientes de confirmación.</p>
        </div>
    </section>

    {{-- Free ecosystem benefits --}}
    <section class="tp-benefits tp-section">
        <div class="tp-container">
            <div class="tp-section-head tp-section-head--left">
                <span class="tp-eyebrow">Gratis para tu agencia</span>
                <h2 class="tp-section-head__title">Todo lo que haces hoy.<br><span class="tp-title-accent">Conecta a la red.</span></h2>
                <p class="tp-section-head__sub">Publica, conéctate y recibe oportunidades sin costo. Empieza mientras tu agencia crece.</p>
            </div>

            <div class="tp-benefits__grid">
                <div class="tp-benefit tp-benefit--lead">
                    <span class="material-symbols-outlined tp-benefit__icon">storefront</span>
                    <h3 class="tp-benefit__title">Publica tu agencia</h3>
                    <p class="tp-benefit__text">Tu perfil en el directorio nacional para que viajeros y operadores te encuentren.</p>
                </div>
                <div class="tp-benefit">
                    <span class="material-symbols-outlined tp-benefit__icon">flight_takeoff</span>
                    <h3 class="tp-benefit__title">Publica viajes</h3>
                    <p class="tp-benefit__text">Cada escapada lista para recibir inscripciones.</p>
                </div>
                <div class="tp-benefit">
                    <span class="material-symbols-outlined tp-benefit__icon">request_quote</span>
                    <h3 class="tp-benefit__title">Recibe consultas</h3>
                    <p class="tp-benefit__text">Oportunidades y pedidos de cotización llegan directo a ti.</p>
                </div>
                <div class="tp-benefit">
                    <span class="material-symbols-outlined tp-benefit__icon">handshake</span>
                    <h3 class="tp-benefit__title">Busca operadores</h3>
                    <p class="tp-benefit__text">Conecta con proveedores evaluados de todo el país.</p>
                </div>
                <div class="tp-benefit">
                    <span class="material-symbols-outlined tp-benefit__icon">verified</span>
                    <h3 class="tp-benefit__title">Verificación básica</h3>
                    <p class="tp-benefit__text">Tu agencia señalizada y genera confianza desde el día uno.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Marketplace in action (bento) --}}
    <section class="tp-market tp-section tp-section--dark" id="red">
        <div class="tp-container">
            <div class="tp-section-head">
                <span class="tp-eyebrow">El marketplace en acción</span>
                <h2 class="tp-section-head__title">Una red que opera todos los días</h2>
            </div>

            <div class="tp-market__bento">
                <div class="tp-bento tp-bento--wide">
                    <span class="tp-bento__label">Viajes publicados</span>
                    <div class="tp-list">
                        @forelse($trips->take(3) as $trip)
                        <a href="{{ route('public.trip-detail', $trip->slug) }}" class="tp-list__row">
                            <span class="tp-list__name">{{ $trip->name }}</span>
                            <span class="tp-list__meta">{{ $trip->destination ?? '—' }}</span>
                            <span class="material-symbols-outlined tp-list__arrow">arrow_forward</span>
                        </a>
                        @empty
                        <p class="tp-bento__empty">Aún no hay viajes publicados en la red.</p>
                        @endforelse
                    </div>
                </div>

                <div class="tp-bento">
                    <span class="tp-bento__label">Categorías</span>
                    <div class="tp-bento__cats">
                        @forelse($categories->take(6) as $category)
                        <a href="{{ route('public.trips', ['categoria' => $category->slug]) }}" class="tp-bento__cat">
                            <span>{{ $category->name }}</span>
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </a>
                        @empty
                        <p class="tp-bento__empty">Categorías próximamente.</p>
                        @endforelse
                    </div>
                </div>

                <div class="tp-bento tp-bento--accent">
                    <span class="tp-eyebrow tp-eyebrow--light">Solicitudes de negocio</span>
                    <p class="tp-bento__stat-head">Cotizaciones<br>en negociación</p>
                    <p class="tp-bento__muted">Conectamos demanda y oferta de forma verificada.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Paid platform growth path --}}
    <section class="tp-growth tp-section" id="plataforma">
        <div class="tp-container">
            <div class="tp-section-head tp-section-head--left">
                <span class="tp-eyebrow">Cuando crezcas</span>
                <h2 class="tp-section-head__title">Activa tu plataforma inteligente</h2>
                <p class="tp-section-head__sub">Empieza gratis en la red y suma el potencial de un sistema completo cuando tu agencia lo necesite.</p>
            </div>

            <div class="tp-growth__list">
                <div class="tp-growth__row">
                    <span class="tp-growth__num">01</span>
                    <h3 class="tp-growth__title">Portal</h3>
                    <p class="tp-growth__text">Tu web administrable con tu marca.</p>
                </div>
                <div class="tp-growth__row">
                    <span class="tp-growth__num">02</span>
                    <h3 class="tp-growth__title">CRM comercial</h3>
                    <p class="tp-growth__text">Sigue el ciclo de vida de cada viajero.</p>
                </div>
                <div class="tp-growth__row">
                    <span class="tp-growth__num">03</span>
                    <h3 class="tp-growth__title">Motor de reservas</h3>
                    <p class="tp-growth__text">Inscripciones paso a paso, plazas y pagos.</p>
                </div>
                <div class="tp-growth__row">
                    <span class="tp-growth__num">04</span>
                    <h3 class="tp-growth__title">Pagos</h3>
                    <p class="tp-growth__text">Planes de pago y recaudación clara.</p>
                </div>
                <div class="tp-growth__row">
                    <span class="tp-growth__num">05</span>
                    <h3 class="tp-growth__title">IA y automatización</h3>
                    <p class="tp-growth__text">Follow-ups y recordatorios sin fricción.</p>
                </div>
                <div class="tp-growth__row">
                    <span class="tp-growth__num">06</span>
                    <h3 class="tp-growth__title">Analítica</h3>
                    <p class="tp-growth__text">Mide conversión, respuesta y recurrencia.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Trust & verification --}}
    <section class="tp-trust tp-section tp-section--light">
        <div class="tp-container">
            <div class="tp-trust__grid">
                <div class="tp-trust__copy">
                    <span class="tp-eyebrow">Confianza verificada</span>
                    <h2 class="tp-section-head__title">La seriedad que el turismo peruano merece</h2>
                    <p class="tp-trust__text">Agencias y operadores evaluados, señalizados y parte de un ecosistema que cuida la calidad de cada experiencia.</p>
                    <ul class="tp-trust__list">
                        <li><span class="material-symbols-outlined">verified</span> Agencias verificadas</li>
                        <li><span class="material-symbols-outlined">badge</span> Operadores homologados</li>
                        <li><span class="material-symbols-outlined">groups</span> Gremios y aliados institucionales</li>
                    </ul>
                </div>
                <div class="tp-trust__card tp-trust__card--accent">
                    <p class="tp-trust__quote">Tourup es la red comercial que nos da visibilidad y nuevas oportunidades de negocio.</p>
                    <p class="tp-trust__attr">Agencia miembro — testimonio por confirmar</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Social proof --}}
    <section class="tp-proof tp-section">
        <div class="tp-container">
            <div class="tp-section-head">
                <span class="tp-eyebrow">La red crece</span>
                <h2 class="tp-section-head__title tp-section-head__title--sm">Agencias que ya son parte</h2>
            </div>
            <div class="tp-proof__row">
                @foreach(['——', '——', '——', '——', '——'] as $logo)
                <span class="tp-proof__logo">{{ $logo }}</span>
                @endforeach
            </div>
            <p class="tp-proof__note">Logotipos de agencias miembro — por confirmar.</p>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="tp-cta tp-section">
        <div class="tp-container">
            <div class="tp-cta__panel">
                <h2 class="tp-cta__title">Únete a la red hoy</h2>
                <p class="tp-cta__text">Publica tu agencia gratis y empieza a recibir oportunidades esta semana.</p>
                <div class="tp-cta__actions">
                    <a href="{{ url('/contacto') }}" class="btn tp-btn--cta tp-btn--lg">Publicar mi Agencia Gratis</a>
                    <a href="{{ url('/acceso-agencia') }}" class="btn tp-btn--white tp-btn--lg">Ingresar</a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
(function () {
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduced) return;
    var els = document.querySelectorAll('[data-count]');
    els.forEach(function (el) {
        var target = parseInt(el.getAttribute('data-count'), 10);
        if (isNaN(target)) return;
        var dur = 900, start = null;
        function step(ts) {
            if (!start) start = ts;
            var p = Math.min((ts - start) / dur, 1);
            el.textContent = Math.round(p * target).toLocaleString('es-PE');
            if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    });
})();
</script>
@endpush