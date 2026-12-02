{{-- Where open requests stand (Camalig design, Dec 2026): one bar split by
     the open stages, then a numbered tile per stage, the finished stage last
     with a check. view: an expression giving { tiles, bar } (stageBoard() in
     resources/js/dashboards.js). Reads num() from the surrounding x-data. --}}
@props(['view', 'five' => false])
<div role="img" :aria-label="{{ $view }}.bar.length ? 'Open requests by stage: ' + {{ $view }}.bar.map((b) => b.label + ' ' + b.value).join(', ') : 'No open requests'" class="flex gap-1 h-2.5">
    <template x-for="b in {{ $view }}.bar" :key="b.key">
        <span class="min-w-2 rounded" :style="'flex:' + b.value + ' 1 0;background:' + b.color"></span>
    </template>
    <span x-show="!{{ $view }}.bar.length" class="flex-1 rounded bg-brand-50"></span>
</div>
<div class="@container flex-1 flex">
    <div class="stage-grid {{ $five ? 'is-five' : '' }}">
        <template x-for="s in {{ $view }}.tiles" :key="s.key">
            <a :href="s.href" class="min-w-0 flex flex-col px-3.5 pt-3 pb-3.5 rounded-xl transition-colors focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-brand-100" :class="s.done ? 'bg-brand-100 hover:bg-brand-200/70' : 'bg-brand-50 hover:bg-brand-100/70'">
                <span class="flex items-start gap-2 text-[12.5px] font-semibold leading-[1.35] text-ink-body">
                    <span class="w-5 h-5 shrink-0 rounded-full grid place-items-center text-[11px] font-extrabold" :style="'background:' + s.color + ';color:' + (s.light ? '#0c3b2e' : '#fff')">
                        <svg x-show="s.done" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                        <span x-show="!s.done" x-text="s.step"></span>
                    </span>
                    <span x-text="s.label"></span>
                </span>
                <span class="mt-auto pt-2.5 text-[26px] font-extrabold leading-none tracking-[-.01em] text-ink tabular-nums" x-text="num(s.value)"></span>
            </a>
        </template>
    </div>
</div>
