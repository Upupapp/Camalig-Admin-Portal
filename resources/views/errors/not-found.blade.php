<x-layouts.guest title="Page not found" image="camalig-mayon-lake.jpg" fullscreen>
    {{-- Any address that is not a page lands here (netlify.toml). It used to be
         the welcome page with no explanation (live test 2026-10-07, PR-3). --}}
    <section class="bg-white rounded-[14px] p-6 sm:p-8">
    <div class="w-12 h-12 rounded-xl bg-gold-50 text-gold-600 flex items-center justify-center mb-5">
        <i data-lucide="map-pin-off" class="w-6 h-6"></i>
    </div>
    <h1 class="font-display text-[28px] font-bold text-ink">This page was not found</h1>
    <p class="text-ink-muted text-sm mt-2">The link may be old, or the address may have a typo.</p>

    <div class="mt-7 space-y-3">
        <a href="{{ route('admin.login') }}" class="flex items-center justify-between gap-3 p-4 rounded-xl border border-[#d9e1dc] bg-white hover:border-brand-600 transition-colors">
            <span class="font-medium text-ink">LGU Personnel sign-in</span>
            <i data-lucide="chevron-right" class="w-5 h-5 text-ink-faint"></i>
        </a>
        <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between gap-3 p-4 rounded-xl border border-[#d9e1dc] bg-white hover:border-brand-600 transition-colors">
            <span class="font-medium text-ink">Dashboard</span>
            <i data-lucide="chevron-right" class="w-5 h-5 text-ink-faint"></i>
        </a>
    </div>
    </section>
</x-layouts.guest>
