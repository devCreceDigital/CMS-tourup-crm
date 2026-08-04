@php
    $social = [
        'facebook'  => \App\Models\Setting::get('facebook', ''),
        'instagram' => \App\Models\Setting::get('instagram', ''),
        'twitter'   => \App\Models\Setting::get('twitter', ''),
        'youtube'   => \App\Models\Setting::get('youtube', ''),
        'linkedin'  => \App\Models\Setting::get('linkedin', ''),
        'whatsapp'  => \App\Models\Setting::get('whatsapp', ''),
    ];
    $socialIcons = [
        'facebook'  => 'facebook',
        'instagram' => 'photo_camera',
        'twitter'   => 'tag',
        'youtube'   => 'smart_display',
        'linkedin'  => 'work',
        'whatsapp'  => 'chat',
    ];
    $footerColumns = [
        'Producto' => [
            ['url' => url('/') . '#plataforma', 'label' => 'Plataforma'],
            ['url' => url('/servicios'),        'label' => 'Operadores'],
            ['url' => route('public.trips'),    'label' => 'Directorio'],
            ['url' => url('/') . '#red',        'label' => 'La Red'],
        ],
        'Recursos' => [
            ['url' => url('/blog'),             'label' => 'Academia'],
            ['url' => url('/preguntas-frecuentes'), 'label' => 'Preguntas Frecuentes'],
            ['url' => url('/sobre-nosotros'),   'label' => 'Sobre Nosotros'],
        ],
        'Legal' => [
            ['url' => url('/privacidad'),       'label' => 'Política de Privacidad'],
            ['url' => url('/terminos'),         'label' => 'Términos y Condiciones'],
        ],
    ];
@endphp
<footer class="tp-footer">
    <div class="tp-footer__inner">
        <div class="tp-footer__top">
            <div class="tp-footer__wordmark">
                <h2 class="tp-footer__brand">{{ $agency->name ?? 'Tourup' }}</h2>
                <p class="tp-footer__tagline">{{ $agency->welcome_phrase ?? 'La red comercial de agencias de turismo del Perú.' }}</p>
                <a href="{{ url('/contacto') }}" class="btn tp-btn--cta tp-btn--sm">Publicar mi Agencia Gratis</a>
            </div>

            <div class="tp-footer__columns">
                @foreach($footerColumns as $heading => $links)
                <div class="tp-footer__col">
                    <h4 class="tp-footer__heading">{{ $heading }}</h4>
                    <ul class="tp-footer__links">
                        @foreach($links as $link)
                            <li><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
                @endforeach
            </div>
        </div>

        <div class="tp-footer__bottom">
            <p class="tp-footer__legal">
                &copy; {{ date('Y') }} {{ $agency->name ?? 'Tourup' }}. Red comercial de agencias de turismo del Perú.
            </p>
            @if(isset($agency->ruc) && $agency->ruc)
            <p class="tp-footer__ruc">RUC: {{ $agency->ruc }}</p>
            @endif
            <div class="tp-footer__social">
                @foreach($social as $net => $url)
                    @if($url)
                        <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($net) }}">
                            <span class="material-symbols-outlined">{{ $socialIcons[$net] }}</span>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</footer>
