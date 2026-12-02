{{-- Sakuna alerts in effect here (GET /admin/dashboard sakuna.alerts: not
     expired, aimed at everyone or this barangay). rows: an Alpine expression,
     the Overview's list by default.
     Camalig design (Dec 2026): a white card; each alert a row with a coloured
     bar for its level, the level chip, its date, title and type. --}}
@props(['rows' => '(dash?.sakuna?.alerts || [])', 'title' => 'Sakuna alerts'])
<div {{ $attributes->merge(['class' => 'flex flex-col']) }}>
    <x-ui.card class="h-full flex flex-col gap-2.5">
        <div class="flex items-center justify-between gap-3">
            <h3 class="flex items-center gap-2 text-[16px] font-bold text-ink"><i data-lucide="siren" class="w-[17px] h-[17px] text-rose-600"></i>{{ $title }}</h3>
            <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-700 text-[12px] font-bold whitespace-nowrap" x-text="{{ $rows }}.length + ' in effect'"></span>
        </div>
        <div class="flex-1 flex flex-col">
            <template x-for="alert in {{ $rows }}" :key="alert.ref">
                <a href="{{ route('admin.sakuna.alerts') }}" class="flex-1 flex gap-3 py-[11px] border-b border-line hover:bg-well -mx-2 px-2 rounded-lg transition-colors">
                    <span class="w-1 shrink-0 rounded-full" :class="{ Critical: 'bg-rose-600', Warning: 'bg-orange-500', Watch: 'bg-amber-400', Advisory: 'bg-teal-500', Information: 'bg-sky-500' }[alert.level] || 'bg-brand-400'"></span>
                    <span class="flex-1 min-w-0 flex flex-col gap-[3px]">
                        <span class="flex items-center justify-between gap-2">
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-bold" :class="{ Critical: 'bg-rose-50 text-rose-700', Warning: 'bg-orange-50 text-orange-700', Watch: 'bg-amber-50 text-amber-800', Advisory: 'bg-teal-50 text-teal-700', Information: 'bg-sky-50 text-sky-700' }[alert.level] || 'bg-brand-50 text-brand-700'" x-text="alert.level"></span>
                            <span class="text-[11.5px] text-ink-muted" x-text="alert.published_at ? new Date(alert.published_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric' }) : ''"></span>
                        </span>
                        <span class="text-[13.5px] font-bold leading-snug text-ink" x-text="alert.title?.en"></span>
                        <span class="text-[12px] text-ink-muted" x-text="alert.type"></span>
                    </span>
                </a>
            </template>
            <p class="flex-1 grid place-items-center py-6 text-center text-sm text-ink-muted" x-show="!{{ $rows }}.length">No alerts in effect.</p>
        </div>
        <a href="{{ route('admin.sakuna.alerts') }}" class="inline-flex items-center gap-1 pt-1 text-[13px] font-bold text-brand-600 hover:text-brand-700">View All Alerts <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </x-ui.card>
</div>
