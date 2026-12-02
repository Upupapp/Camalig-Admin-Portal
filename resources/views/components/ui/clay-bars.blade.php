{{-- The pressed-track bar list of the dashboards (18 Nov; it was copied inline
     six times). rows: an Alpine expression for [{ label, value, pct, key?,
     text?, sub?, tag?, tone?, dot? }]: pct is the bar's width (0-100), text
     replaces the number on the right, sub is a line under the bar, tone the
     bar's colour (brand, sea, orange, gold, teal, rose, slate, indigo, violet) and dot a coloured
     dot before the label (orange, slate, brand, rose). columns: two columns
     from md up, for a card as wide as the page. --}}
@props(['rows', 'empty' => 'Nothing to show yet.', 'valueSuffix' => '', 'tone' => 'brand', 'columns' => false])

<div {{ $attributes->merge(['class' => $columns ? 'grid gap-x-8 gap-y-3.5 md:grid-cols-2' : 'flex-1 flex flex-col justify-between gap-3.5']) }}>
    <template x-for="row in ({{ $rows }})" :key="row.key ?? row.label">
        <div>
            <div class="flex items-center justify-between gap-3 mb-[5px]">
                <span class="flex items-center gap-2 min-w-0 text-[13px] font-semibold text-ink">
                    <span x-show="row.dot" class="w-2 h-2 rounded-full shrink-0" :class="{ orange: 'bg-orange-500', slate: 'bg-slate-300', brand: 'bg-brand-500', rose: 'bg-rose-500' }[row.dot]"></span>
                    <span class="truncate" x-text="row.label"></span>
                    <span x-show="row.tag" class="text-[10.5px] font-bold uppercase text-ink-faint shrink-0" x-text="row.tag"></span>
                </span>
                <span class="text-[13px] font-bold text-[#33443a] shrink-0 tabular-nums" x-text="row.text ?? (Number(row.value || 0).toLocaleString('en-PH') + @js($valueSuffix))"></span>
            </div>
            <div class="h-[7px] rounded-full bg-[#dde9e0] overflow-hidden">
                <div class="h-full rounded-full bg-gradient-to-r transition-all duration-[600ms] ease-standard"
                     :class="{ brand: 'from-[#2f6a4f] to-[#a3c4a8]', sea: 'from-[#0a6f8f] to-[#4fbad6]', orange: 'from-[#b46617] to-[#e0a100]', gold: 'from-gold-500 to-gold-300', teal: 'from-[#0f766e] to-[#4fbad6]', rose: 'from-rose-500 to-rose-300', slate: 'from-slate-400 to-slate-300', indigo: 'from-indigo-500 to-indigo-300', violet: 'from-[#5b4fe0] to-[#a39cf4]' }[row.tone || @js($tone)]"
                     :style="'width:' + Math.max(row.value ? 3 : 0, row.pct || 0) + '%'"></div>
            </div>
            <p x-show="row.sub" class="mt-1 text-[11.5px] text-ink-muted tabular-nums" x-text="row.sub"></p>
        </div>
    </template>
    <div x-show="!({{ $rows }}).length" class="my-auto py-6 text-center">
        <span aria-hidden="true" class="mx-auto mb-2 w-10 h-10 rounded-full bg-brand-100 text-brand-600 grid place-items-center"><i data-lucide="chart-column" class="w-5 h-5"></i></span>
        <p class="text-sm font-semibold text-ink-muted">{{ $empty }}</p>
    </div>
</div>
