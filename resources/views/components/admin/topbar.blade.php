@props(['title' => 'Dashboard', 'subtitle' => null])

@php
    // The top bar's search (x-ui.global-search): the pages this account holds
    // (by module), and where its results open; the rest loads on first focus.
    $searchConfig = [
        'portal' => 'admin',
        'pages' => [
            ['en' => 'Dashboard', 'icon' => 'layout-dashboard', 'href' => route('admin.dashboard')],
            ['en' => 'Constituents', 'icon' => 'users', 'href' => route('admin.constituents'), 'module' => 'constituents'],
            ['en' => 'Papeles', 'icon' => 'folder-open', 'href' => route('admin.papeles'), 'module' => 'papeles'],
            ['en' => 'Dokyu — Document Requests', 'icon' => 'file-text', 'href' => route('admin.document-requests'), 'module' => 'dokyu'],
            ['en' => 'Tulong — Assistance Requests', 'icon' => 'hand-heart', 'href' => route('admin.assistance-requests'), 'module' => 'tulong'],
            ['en' => 'Sakuna — Disaster Management', 'icon' => 'shield-alert', 'href' => route('admin.sakuna'), 'module' => 'sakuna'],
            ['en' => 'Payments', 'icon' => 'receipt', 'href' => route('admin.payments'), 'module' => 'payments'],
            ['en' => 'Balita — News, Events, Blotter', 'icon' => 'megaphone', 'href' => route('admin.communications'), 'module' => 'communications'],
            ['en' => 'Reports & Analytics', 'icon' => 'file-chart-column', 'href' => route('admin.reports'), 'module' => 'reports'],
            ['en' => 'User Management', 'icon' => 'user-cog', 'href' => route('admin.users'), 'module' => 'user_management'],
            ['en' => 'Internal Forms', 'icon' => 'clipboard-list', 'href' => route('admin.internal-forms')],
            ['en' => 'Settings', 'icon' => 'settings', 'href' => route('admin.settings')],
            ['en' => 'Direktoryo — Offices and Barangays', 'icon' => 'book-user', 'href' => route('admin.settings.directory')],
            // A tab of Settings (2026-11-18). comm_feedback is a Communications submodule, so its holders hold the module.
            ['en' => 'Feedback — Residents\' Tickets', 'icon' => 'message-square-reply', 'href' => route('admin.settings.feedback'), 'module' => 'communications'],
            ['en' => 'Audit Logs', 'icon' => 'scroll-text', 'href' => route('admin.audit-logs')],
        ],
        'routes' => [
            'dokyu' => route('admin.document-requests'),
            'tulong' => route('admin.assistance-requests'),
            'constituents' => route('admin.constituents'),
        ],
        'barangays' => config('camalig.barangays'),
    ];
@endphp

{{-- Camalig design (December 2026): the page title on the canvas, the
     dashboard's view menu beside it, then the search, the dashboard's report
     button, Scan ID, the bell and the account menu. No subtitle and no clock.
     z-30, not z-20 (manual test 2026-11-06): a page card lifted to z-20 for
     its pop-over painted over the account and bell menus. Below the phone
     menu's overlay (z-40).
     The dashboard's views (overview, office, barangay...) come from the
     dashboard page (dashboardHost, resources/js/dashboards.js) as a
     `dashboard-views` window event; picking one sends `dashboard-show` back.
     Live updates (2026-11-15) start here, beside the bell: $store.live reads
     the API's change counters every second (resources/js/app.js). --}}
<header
    class="relative z-30 flex items-center gap-3 flex-wrap lg:flex-nowrap min-h-[52px] shrink-0"
    x-data="{ dv: null, viewsOpen: false, downloadReady: false }"
    x-init="$store.adminNotifications.load(); $store.adminNotifications.poll(); $store.live.start()"
    @dashboard-views.window="dv = $event.detail; $nextTick(() => window.renderIcons?.())"
    @dashboard-download-ready.window="downloadReady = !!$event.detail"
>
    <button aria-label="Open menu" @click="mobileOpen = true" class="lg:hidden w-11 h-11 rounded-xl bg-white grid place-items-center text-ink-body shrink-0">
        <i data-lucide="menu" class="w-5 h-5"></i>
    </button>
    {{-- data-page-*: a page with tabs may retitle itself. --}}
    <h1 data-page-title class="shrink-0 mr-1 text-[24px] lg:text-[28px] font-extrabold tracking-[-.02em] leading-tight text-ink truncate">{{ $title }}</h1>

    {{-- The dashboard's views, as a menu beside the title (owner's choice, Dec 2026). --}}
    <div x-show="dv && dv.views.length > 1" x-cloak class="relative shrink-0" @click.outside="viewsOpen = false" @keydown.escape.window="viewsOpen = false">
        <button type="button" @click="viewsOpen = !viewsOpen" :aria-expanded="viewsOpen" :aria-label="'Dashboard view: ' + (dv?.views.find((v) => v.key === dv.view)?.label ?? '')"
            class="h-10 pl-3 pr-2.5 flex items-center gap-2 rounded-[10px] bg-white text-[13.5px] font-bold text-ink hover:bg-brand-50 transition-colors">
            {{-- The icon sits in a span: Lucide swaps the <i> for an <svg>, and a
                 swapped template root would lose the loop's `v`. --}}
            <template x-for="v in (dv?.views || []).filter((v) => v.key === dv.view)" :key="v.key">
                <span class="grid place-items-center text-brand-600"><i :data-lucide="v.icon" class="w-4 h-4"></i></span>
            </template>
            <span x-text="dv?.views.find((v) => v.key === dv.view)?.label"></span>
            <i data-lucide="chevron-down" class="w-4 h-4 text-ink-muted transition-transform duration-[160ms]" :class="viewsOpen && 'rotate-180'"></i>
        </button>
        <div x-show="viewsOpen" x-cloak x-transition.opacity.duration.150ms class="absolute left-0 top-12 w-[230px] p-2 rounded-xl bg-white shadow-float z-50" role="menu">
            <p class="px-3 pt-1.5 pb-2 text-[11px] font-bold uppercase tracking-[.08em] text-ink-muted">Dashboard views</p>
            <template x-for="v in (dv?.views || [])" :key="v.key">
                <button type="button" role="menuitem" @click="viewsOpen = false; $dispatch('dashboard-show', v.key)" :aria-current="v.key === dv.view ? 'page' : 'false'"
                    class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-left text-[13.5px] transition-colors"
                    :class="v.key === dv.view ? 'bg-brand-100 text-ink font-bold' : 'text-ink-body hover:bg-brand-50'">
                    <i :data-lucide="v.icon" class="w-4 h-4"></i><span x-text="v.label"></span>
                </button>
            </template>
        </div>
    </div>

    <span class="flex-1 hidden lg:block"></span>

    <div class="ml-auto lg:ml-0 flex items-center gap-2.5 min-w-0">
        {{-- A placeholder that fits the box (UI sweep 2026-11-18). --}}
        <x-ui.global-search :config="$searchConfig" placeholder-en="Search residents, requests, etc." width="w-56 lg:w-60 xl:w-[300px] 2xl:w-[340px]" />

        {{-- The dashboard's report: Export Report on the Overview and the area
             dashboards, Download Report on an office's or a barangay's
             dashboard once it can print. --}}
        <a href="{{ route('admin.reports') }}" x-show="dv && dv.view !== 'department' && dv.view !== 'barangay' && $store.session.can('reports')" x-cloak title="Export Report"
            class="shrink-0 h-11 px-3.5 flex items-center gap-2 rounded-xl bg-brand-600 text-white text-[13.5px] font-bold whitespace-nowrap hover:bg-brand-700 transition-colors">
            <i data-lucide="download" class="w-4 h-4"></i><span class="hidden 2xl:inline">Export Report</span>
        </a>
        <button type="button" x-show="dv && (dv.view === 'department' || dv.view === 'barangay') && downloadReady" x-cloak @click="$dispatch('dashboard-download')" title="Download Report"
            class="shrink-0 h-11 px-3.5 flex items-center gap-2 rounded-xl bg-brand-600 text-white text-[13.5px] font-bold whitespace-nowrap hover:bg-brand-700 transition-colors">
            <i data-lucide="file-down" class="w-4 h-4"></i><span class="hidden 2xl:inline">Download Report</span>
        </button>

        <span aria-hidden="true" class="hidden sm:block w-px h-7 bg-[#dde3de] mx-0.5"></span>

        {{-- Scan ID (welfare round 2026-10-29): who a presented ID belongs to,
             and a minor's or a PWD's guardian. For officers who read the
             registry; the window and its logic load on the first press. --}}
        <button type="button" x-show="$store.session.canPerm('const_resident', 'view')" x-cloak @click="window.openIdScan()" aria-label="Scan ID" title="Scan ID: who it belongs to, and a minor's or a PWD's guardian" class="w-[42px] h-[42px] shrink-0 rounded-xl grid place-items-center text-ink-body hover:bg-white hover:text-ink transition-colors">
            <i data-lucide="scan-qr-code" class="w-[18px] h-[18px]"></i>
        </button>

        {{-- The bell (x-notifications.bell): filters, Mark all as read, See all notifications (28 Nov 2026). --}}
        <x-notifications.bell portal="admin" />

        <span aria-hidden="true" class="hidden sm:block w-px h-7 bg-[#dde3de] mx-0.5"></span>

        <div class="relative" x-data="dropdown" @click.outside="close">
            <button @click="toggle" class="h-[50px] pl-1 pr-2 flex items-center gap-2.5 rounded-xl hover:bg-white transition-colors">
                <div class="w-[42px] h-[42px] rounded-xl bg-brand-600 text-white grid place-items-center font-extrabold text-[13.5px] shrink-0" x-text="$store.session.initials()"></div>
                <span class="hidden xl:block text-left max-w-[150px]">
                    <span class="block text-[13.5px] font-bold text-ink leading-tight truncate" x-text="$store.session.account?.name ?? 'Guest Preview'"></span>
                    <span class="block text-xs text-ink-muted leading-tight truncate" x-text="$store.session.account?.role ?? 'Not signed in'"></span>
                </span>
                <i data-lucide="chevron-down" class="w-4 h-4 text-ink-muted hidden sm:block transition-transform duration-[160ms] ease-standard" :class="open && 'rotate-180'"></i>
            </button>

            <div
                x-show="open"
                x-transition:enter="transition duration-[200ms] ease-emphasized"
                x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-cloak
                class="absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-float overflow-hidden z-50 origin-top-right p-2"
            >
                <div class="px-3 pt-2 pb-3 border-b border-line">
                    <p class="text-sm font-bold text-ink" x-text="$store.session.account?.name ?? 'Guest Preview'"></p>
                    <div class="flex items-center gap-2 mt-1">
                        <span
                            x-show="$store.session.account"
                            x-cloak
                            class="inline-flex items-center gap-1 text-[10px] font-semibold rounded-full px-2 py-0.5 shrink-0 whitespace-nowrap"
                            :class="$store.session.account?.scope === 'Municipal' ? 'clay-gold-light' : 'bg-purple-50 text-purple-700'"
                        >
                            <i :data-lucide="$store.session.account?.scope === 'Municipal' ? 'landmark' : 'map-pin'" class="w-2.5 h-2.5"></i>
                            <span x-text="$store.session.scopePill()"></span>
                        </span>
                        <p class="text-xs text-ink-muted font-mono truncate min-w-0" x-text="$store.session.account?.id ?? 'No account selected'"></p>
                    </div>
                </div>
                <a href="#" @click.prevent="open = false; $dispatch('open-my-profile')" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-ink-body hover:bg-brand-50 rounded-lg transition-colors">
                    <i data-lucide="user" class="w-4 h-4 text-ink-muted"></i>My Profile
                </a>
                {{-- Without Settings: Feedback for whoever answers residents' tickets (2026-11-18), Direktoryo,
                     or the Facebook Page card for anyone who can post in Balita (2026-10-29), in that order (as the page lands).
                     A Department Head's Service Catalog (their types, round 2) is not Settings: canSettings() in app.js. --}}
                <a :href="$store.session.canSettings() ? '{{ route('admin.settings') }}' : ($store.session.canPerm('comm_feedback', 'view') ? '{{ route('admin.settings.feedback') }}' : (($store.session.canPerm('comm_directory', 'view') || $store.session.canPerm('comm_barangay_directory', 'view')) ? '{{ route('admin.settings.directory') }}' : '{{ route('admin.settings') }}?tab=integrations'))" href="{{ route('admin.settings') }}"
                   x-show="$store.session.canSettings() || $store.session.canPerm('comm_feedback', 'view') || $store.session.canPerm('comm_directory', 'view') || $store.session.canPerm('comm_barangay_directory', 'view') || $store.session.canPerm('comm_news', 'create') || $store.session.canPerm('set_system', 'view')" x-cloak class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-ink-body hover:bg-brand-50 rounded-lg transition-colors">
                    <i data-lucide="settings" class="w-4 h-4 text-ink-muted"></i>Settings
                </a>
                <div class="border-t border-line my-1.5"></div>
                <a href="{{ route('logout') }}" @click="$store.session.logout()" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                    <i data-lucide="log-out" class="w-4 h-4"></i>Sign Out
                </a>
            </div>
        </div>
    </div>
    <x-admin.id-scan />
</header>
