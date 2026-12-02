@props(['title' => 'Welcome', 'image' => 'camalig-mayon-lake.jpg', 'fullscreen' => false, 'langSwitch' => true, 'variant' => 'default'])
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} — Camalig LGU Portal</title>
    <link rel="icon" href="{{ asset('images/camalig/camalig-seal-64.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if ($variant === 'signin')
        {{-- The loading screen shows once per session: skip it before first paint on a return visit. --}}
        <script>try { if (sessionStorage.getItem('camalig.splash') === '1') document.documentElement.classList.add('splash-seen'); } catch (e) {}</script>
    @endif
</head>
<body class="h-full font-sans antialiased {{ $fullscreen ? 'overflow-hidden' : '' }}">
    {{-- First on the page: a keyboard or screen-reader user jumps past the navigation (WCAG 2.4.1, 2026-10-17). --}}
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[200] focus:rounded-xl focus:bg-white focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-brand-700 focus:shadow-lg focus:outline-none focus:ring-4 focus:ring-brand-200"><span x-text="$store.lang.current === 'en' ? 'Skip to content' : 'Lumaktaw sa nilalaman'">Lumaktaw sa nilalaman</span></a>
    @if ($variant === 'signin')
    {{-- The sign-in (Camalig design, Dec 2026): the loading screen first, then
         the form on the left and photos of Camalig turning on the right. --}}
    <x-ui.splash />
    <div class="{{ $fullscreen ? 'h-[calc(100vh/var(--ui-zoom))] overflow-hidden' : 'min-h-[calc(100vh/var(--ui-zoom))]' }} grid lg:grid-cols-2 bg-canvas text-ink-body">
        <div class="flex flex-col items-center justify-center px-5 py-10 sm:px-14 sm:py-12 {{ $fullscreen ? 'h-full overflow-y-auto scrollbar-thin' : '' }}">
            <div class="w-full max-w-[460px] flex flex-col items-center text-center">
                <img src="{{ asset('images/camalig/camalig-seal.png') }}" alt="Municipality of Camalig seal" class="w-[76px] h-[76px] rounded-full">
                <main id="main-content" tabindex="-1" class="w-full focus:outline-none">
                    {{ $slot }}
                </main>
                <p class="mt-7 text-[13.5px] leading-[1.55] text-ink-muted">No account yet? The ICT Office creates accounts for LGU personnel.<br>Need help? Call the Municipal Hall at <a href="tel:+63524841931" class="font-bold text-brand-600 hover:underline underline-offset-[3px]">(052) 484-1931</a>.</p>
            </div>
        </div>

        @php
            $slides = [
                ['camalig-mayon-lake.jpg', 'center 30%', 'Mayon Volcano seen across Sumlang Lake'],
                ['camalig-church.jpg', '6% 55%', 'The old stone church of Camalig'],
                ['camalig-rafts.jpg', 'center 50%', 'Bamboo rafts on the lake in Camalig'],
                ['camalig-mayon-road.jpg', 'center 40%', 'A road in Camalig with Mayon Volcano behind it'],
            ];
        @endphp
        <aside
            class="hidden lg:block relative overflow-hidden bg-[#cfe0d4]"
            aria-roledescription="carousel" aria-label="Photos of Camalig"
            x-data="{
                i: 0,
                n: {{ count($slides) }},
                init() {
                    let reduce = false;
                    try { reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches; } catch (e) {}
                    if (!reduce) setInterval(() => { this.i = (this.i + 1) % this.n; }, 5000);
                },
            }"
        >
            @foreach ($slides as $k => [$file, $pos, $alt])
                <div class="signin-slide absolute inset-0 bg-cover bg-no-repeat" role="img" aria-label="{{ $alt }}"
                    style="background-image: url('{{ asset('images/camalig/' . $file) }}'); background-position: {{ $pos }}; opacity: {{ $k === 0 ? 1 : 0 }}"
                    :style="{ opacity: i === {{ $k }} ? 1 : 0 }" :aria-hidden="i === {{ $k }} ? 'false' : 'true'"></div>
            @endforeach
            <div class="absolute inset-x-0 bottom-0 h-[140px] bg-[linear-gradient(180deg,rgb(6_24_28/0),rgb(6_24_28/.4))]" aria-hidden="true"></div>
            <div class="absolute inset-x-0 bottom-[22px] flex justify-center">
                @foreach ($slides as $k => $slide)
                    <button type="button" class="signin-dot" @click="i = {{ $k }}" :aria-current="i === {{ $k }} ? 'true' : 'false'" aria-current="{{ $k === 0 ? 'true' : 'false' }}" aria-label="Show photo {{ $k + 1 }} of {{ count($slides) }}"></button>
                @endforeach
            </div>
        </aside>
    </div>
    @else
    {{-- The public pages (Verify, not found): one centred column on the soft
         green canvas, the municipality's name on top (Camalig design, Dec 2026). --}}
    <div class="relative min-h-[calc(100vh/var(--ui-zoom))] flex flex-col items-center px-5 pt-10 pb-14 text-ink-body bg-[radial-gradient(760px_440px_at_90%_-8%,rgb(109_151_115/.42),transparent_70%),radial-gradient(600px_440px_at_6%_106%,rgb(255_225_26/.36),transparent_70%)] bg-[#edf6f0]">
        @if ($langSwitch)
            {{-- Choose the language before anything else (live test 2026-10-07, UX-6). --}}
            <div class="absolute top-4 right-4 sm:top-6 sm:right-6 z-10 inline-flex p-1 rounded-xl bg-white text-[12.5px] font-semibold" role="group" aria-label="Wika / Language">
                <button type="button" @click="$store.lang.set('fil')" :aria-pressed="$store.lang.current !== 'en'"
                    :class="$store.lang.current !== 'en' ? 'bg-brand-600 text-white font-bold' : 'text-ink-muted hover:text-ink'" class="px-3.5 py-2 rounded-lg transition-colors duration-200">Filipino</button>
                <button type="button" @click="$store.lang.set('en')" :aria-pressed="$store.lang.current === 'en'"
                    :class="$store.lang.current === 'en' ? 'bg-brand-600 text-white font-bold' : 'text-ink-muted hover:text-ink'" class="px-3.5 py-2 rounded-lg transition-colors duration-200">English</button>
            </div>
        @endif
        <header class="flex items-center gap-3 mb-[26px] {{ $langSwitch ? 'mt-12 sm:mt-0' : '' }}">
            <img src="{{ asset('images/camalig/camalig-seal-128.png') }}" alt="Municipality of Camalig seal" class="w-[52px] h-[52px] rounded-full ring-[3px] ring-gold-400">
            <div>
                <p class="text-[16px] font-extrabold text-ink">Municipality of Camalig</p>
                <p class="text-[12.5px] text-[#4f6157]">Province of Albay</p>
            </div>
        </header>
        <main id="main-content" tabindex="-1" class="w-full max-w-[640px] flex flex-col gap-4 focus:outline-none">
            {{ $slot }}
        </main>
        <div class="w-full max-w-[640px] h-px mt-7 bg-[#e3e9e5]" aria-hidden="true"></div>
    </div>
    @endif

    <x-ui.toast-container />
</body>
</html>
