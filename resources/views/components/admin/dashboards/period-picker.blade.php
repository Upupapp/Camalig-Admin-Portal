{{-- The period a dashboard or a printed report covers. Days are Camalig's.
     Reads periods, period, from and to from the surrounding x-data.
     variant="seg": the dashboards' segmented control (Camalig design, Dec
     2026) filling its column: 7 days, 30 days, this year. The Reports page
     keeps the full row of choices, with two dates for Custom. --}}
@props(['variant' => 'row'])
@if ($variant === 'seg')
    <div class="dash-seg" role="group" aria-label="Period">
        <template x-for="p in periods" :key="p.key">
            <button type="button" @click="setPeriod(p.key)" :aria-pressed="period === p.key ? 'true' : 'false'" x-text="p.label"></button>
        </template>
    </div>
@else
<div class="flex flex-wrap items-end gap-2">
    <div class="inline-flex flex-wrap p-1 rounded-[10px] border border-[#e3efe6] bg-brand-50" role="group" aria-label="Period">
        <template x-for="p in periods" :key="p.key">
            <button type="button" @click="setPeriod(p.key)" :aria-pressed="period === p.key"
                class="px-3 py-1.5 rounded-[7px] text-[12.5px] transition-colors duration-200"
                :class="period === p.key ? 'bg-white text-brand-600 font-bold shadow-[0_1px_2px_rgb(10_34_26/.1)]' : 'font-semibold text-ink-muted hover:text-ink'"
                x-text="p.label"></button>
        </template>
    </div>
    <div x-show="period === 'custom'" x-cloak class="flex flex-wrap items-center gap-2">
        <label class="sr-only" :for="$id('from')">From</label>
        <input :id="$id('from')" type="date" x-model="from" @change="customChanged()" class="text-xs rounded-[10px] py-2 px-3 border border-[#e3efe6] bg-brand-50 focus:bg-white focus:ring-4 focus:ring-brand-100 outline-none">
        <span class="text-xs text-ink-muted">to</span>
        <label class="sr-only" :for="$id('to')">To</label>
        <input :id="$id('to')" type="date" x-model="to" @change="customChanged()" class="text-xs rounded-[10px] py-2 px-3 border border-[#e3efe6] bg-brand-50 focus:bg-white focus:ring-4 focus:ring-brand-100 outline-none">
    </div>
    <p x-show="periodTooLong?.()" x-cloak role="alert" class="w-full text-xs text-rose-600">A report covers at most two years. Choose a shorter period.</p>
</div>
@endif
