@php
    $navItems = [
        ['url' => url('/') . '#red',             'label' => 'Red',             'match' => '/',             'icon' => 'hub'],
        ['url' => route('public.trips'),         'label' => 'Directorio',      'match' => 'viajes*',        'icon' => 'explore'],
        ['url' => route('public.trips'),         'label' => 'Viajes',          'match' => 'viajes*',        'icon' => 'flight_takeoff'],
        ['url' => url('/servicios'),             'label' => 'Operadores',      'match' => 'servicios',      'icon' => 'handshake'],
        ['url' => url('/') . '#plataforma',      'label' => 'Plataforma',      'match' => 'plataforma',     'icon' => 'dashboard'],
        ['url' => url('/blog'),                  'label' => 'Academia',        'match' => 'blog*',          'icon' => 'school'],
    ];
    $isActive = function ($match) {
        if ($match === '/') return request()->is('/');
        if ($match === 'plataforma') return request()->is('/') && str_contains(request()->fullUrl(), '#plataforma');
        return request()->is($match);
    };
@endphp
<header class="navbar tp-nav" id="navbar">
    <div class="tp-nav__inner">
        <a href="{{ url('/') }}" class="tp-nav__brand" aria-label="{{ $agency->name ?? 'Tourup' }} — Inicio">
            @if(isset($agency) && $agency->logo)
                <img src="{{ asset('storage/' . $agency->logo) }}" alt="{{ $agency->name ?? 'Tourup' }}">
            @else
                <span class="tp-nav__wordmark">Tourup<span class="tp-nav__wordmark-dot">.</span></span>
            @endif
        </a>

        <nav class="tp-nav__links" id="mobile-menu" aria-label="Navegación principal">
            @foreach($navItems as $item)
                <a href="{{ $item['url'] }}" class="{{ $isActive($item['match']) ? 'is-active' : '' }}">
                    <span class="material-symbols-outlined tp-nav__link-icon">{{ $item['icon'] }}</span>
                    {{ $item['label'] }}
                </a>
            @endforeach
            <div class="tp-nav__actions">
                <a href="{{ url('/acceso-agencia') }}" class="tp-nav__login">Ingresar</a>
                <a href="{{ url('/contacto') }}" class="btn tp-btn--cta tp-btn--sm">
                    Publicar mi Agencia Gratis
                </a>
            </div>
        </nav>

        <div class="tp-nav__toggle-wrap">
            <button id="mobile-menu-btn" class="navbar__toggle tp-nav__toggle" aria-label="Abrir menú" aria-expanded="false" aria-controls="mobile-menu">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>
    </div>
</header>
