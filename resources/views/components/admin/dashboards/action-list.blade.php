{{-- "Needs your action" (owner, 18 Nov): the work waiting on this account,
     each row counted and scoped by the server (GET /admin/dashboard/inbox,
     loaded once by dashboardHost) and opening the list it counts. Only items
     with a count come; none at all reads "Nothing waiting on you."
     Camalig design (Dec 2026): flat rows with a tinted icon square, the title
     and its note, and the count in a pale green chip; long lists scroll. --}}
<div {{ $attributes->merge(['class' => 'action-list flex-1 min-h-0 flex flex-col']) }}>
    <x-ui.card class="h-full flex flex-col gap-2">
        <div class="flex items-center justify-between gap-3 pb-1.5">
            <h3 class="text-[16px] font-bold text-ink">Needs your action</h3>
            <span x-show="shownInbox.length" x-cloak class="px-2.5 py-1 rounded-full bg-gold-400 text-ink inline-flex items-center text-[12px] font-extrabold tabular-nums whitespace-nowrap" x-text="Number(inboxTotal).toLocaleString('en-PH') + ' waiting'"></span>
        </div>
        <div x-show="!inboxReady" class="space-y-3 py-1">
            @for ($i = 0; $i < 3; $i++)
                <div class="flex items-center gap-3"><x-ui.skeleton class="h-[34px] w-[34px] rounded-[9px]" /><x-ui.skeleton class="h-4 flex-1" /></div>
            @endfor
        </div>
        <div x-show="inboxReady" x-cloak class="flex-1 min-h-0 overflow-y-auto scrollbar-thin -mx-2 px-0 flex flex-col">
            <template x-for="(item, i) in shownInbox" :key="item.key">
                <a :href="item.href" class="group flex-1 min-h-[50px] flex items-center gap-3 p-2 rounded-[10px] hover:bg-well transition-colors duration-150">
                    <span class="w-[34px] h-[34px] rounded-[9px] grid place-items-center shrink-0" :class="inboxTone(item).icon">
                        <i :data-lucide="inboxIcon(item)" class="w-[17px] h-[17px]"></i>
                    </span>
                    <span class="min-w-0 flex-1 leading-[1.3]">
                        <span class="block text-[13.5px] font-bold text-ink" x-text="item.label"></span>
                        <span x-show="item.sublabel" class="block text-[12px] text-ink-muted" x-text="item.sublabel"></span>
                    </span>
                    <span class="shrink-0 min-w-[30px] h-[26px] px-2 rounded-[7px] grid place-items-center text-[13px] font-extrabold tabular-nums" :class="inboxTone(item).pill" x-text="Number(item.count).toLocaleString('en-PH')"></span>
                </a>
            </template>
            <div x-show="!shownInbox.length" class="flex-1 mx-2 bg-well rounded-xl px-4 py-5 text-center grid place-content-center">
                <span class="mx-auto mb-2 w-10 h-10 rounded-full bg-brand-100 text-brand-600 grid place-items-center"><i data-lucide="circle-check" class="w-5 h-5"></i></span>
                <p class="text-[13.5px] font-bold text-ink">Nothing waiting on you.</p>
                <p class="mt-1 text-[12px] text-ink-muted">New work shows here as soon as it comes in.</p>
            </div>
        </div>
        <p x-show="inboxReady && shownInbox.length" x-cloak class="pt-1 text-[12px] text-ink-muted">New work shows here as soon as it comes in.</p>
    </x-ui.card>
</div>
