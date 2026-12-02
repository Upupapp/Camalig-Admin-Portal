{{-- The clay doughnut (design handoff README "Donut cards", STYLE_GUIDE §3.13).
     rows: an Alpine expression for [{ label, value, color? }]. Colours come from
     the chart palette, largest slice first, unless keepColors (a severity scale
     whose colours mean something). Hovering a slice or its legend row lifts it;
     the centre then shows that row's count and share. --}}
@props(['rows', 'totalLabel' => 'Total', 'empty' => 'No data yet.', 'keepColors' => false, 'side' => false])
{{-- side: the legend beside the doughnut from sm up, for a short card. --}}

<div x-data="clayDonut({{ $keepColors ? '{ keep: true }' : '' }})" x-effect="draw({{ $rows }})" @mouseleave="hover = null" {{ $attributes->merge(['class' => $side ? 'flex-1 flex flex-col sm:flex-row items-center justify-center gap-5' : 'flex-1 flex flex-col items-center justify-center gap-5']) }}>
    <div class="relative max-w-full aspect-square shrink-0 {{ $side ? 'w-[156px]' : 'w-[156px]' }}">
        <svg viewBox="0 0 200 200" class="w-full h-full overflow-visible" aria-hidden="true">
            <circle cx="100" cy="100" r="81" fill="none" stroke="#f3f8f4" stroke-width="27"></circle>
            <g x-ref="segs"></g>
        </svg>
        <div class="absolute inset-[32px] rounded-full grid place-items-center text-center pointer-events-none">
            <div class="px-2 min-w-0">
                <p class="text-[24px] font-extrabold leading-none tracking-[-.02em] text-ink tabular-nums" x-text="(hover !== null && rows[hover] ? rows[hover].value : total).toLocaleString()"></p>
                <p class="mt-1 text-[11px] leading-tight text-ink-muted" x-text="hover !== null && rows[hover] ? rows[hover].label + ' · ' + pct(rows[hover]) + '%' : @js($totalLabel)">{{ $totalLabel }}</p>
            </div>
        </div>
    </div>
    <div class="w-full space-y-0.5 {{ $side ? 'sm:flex-1 sm:min-w-0' : '' }}">
        <template x-for="(row, i) in rows" :key="row.label">
            <div
                class="flex items-center gap-2 px-2 py-1 rounded-lg transition-all duration-200 cursor-default"
                :class="hover === i ? 'bg-well' : (hover !== null ? 'opacity-50' : '')"
                @mouseenter="hover = i"
            >
                <span class="w-[9px] h-[9px] rounded-[3px] shrink-0" :style="'background:' + row.color"></span>
                <span class="flex-1 min-w-0 truncate leading-snug text-[12.5px] text-ink-body" x-text="row.label"></span>
                <span class="text-[13px] font-extrabold text-ink tabular-nums" x-text="row.value.toLocaleString()"></span>
                <span class="w-9 text-right text-[11.5px] text-ink-muted tabular-nums" x-text="pct(row) + '%'"></span>
            </div>
        </template>
        <p x-show="!rows.length" class="text-sm text-ink-muted text-center py-2">{{ $empty }}</p>
    </div>
</div>
