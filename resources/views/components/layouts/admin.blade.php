@props(['title' => 'Dashboard', 'subtitle' => null, 'active' => 'dashboard'])
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} — Camalig LGU Administrative Portal</title>
    <link rel="icon" href="{{ asset('images/camalig/camalig-seal-64.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased">
    {{-- First on the page: a keyboard or screen-reader user jumps past the navigation (WCAG 2.4.1, 2026-10-17). --}}
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[200] focus:rounded-xl focus:bg-white focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-brand-700 focus:shadow-lg focus:outline-none focus:ring-4 focus:ring-brand-200">Skip to content</a>
    {{-- Camalig design (December 2026): a white sidebar flush with the left
         edge, and the page on a light grey canvas with white cards. The shell
         stays full height (pop-ups and the Dokyu print path depend on it). --}}
    <div class="relative isolate flex h-[calc(100vh/var(--ui-zoom))] overflow-hidden bg-canvas" x-data="{ collapsed: false, mobileOpen: false }">
        <x-admin.sidebar :active="$active" />
        <x-admin.my-profile />

        <div class="flex-1 flex flex-col min-w-0">
            <div class="shrink-0 px-4 pt-4 pb-4 lg:px-7 lg:pt-[22px] lg:pb-[18px]">
                <x-admin.topbar :title="$title" :subtitle="$subtitle" />
            </div>

            <main id="main-content" tabindex="-1" class="focus:outline-none flex-1 overflow-y-auto scrollbar-thin px-4 pb-8 lg:px-7 lg:pb-8">
                {{-- TAB 08: no session -> the portal shows nothing but a way in.
                     Gated here, once, rather than in each of the admin pages. --}}
                <div x-show="!$store.session.account" x-cloak>
                    <x-admin.sign-in-required />
                </div>

                <div x-show="$store.session.account" x-cloak>
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    <x-ui.toast-container />
</body>
</html>
