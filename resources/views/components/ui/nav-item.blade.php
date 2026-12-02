@props(['href' => '#', 'icon', 'label', 'labelEn' => null, 'active' => false, 'badge' => null, 'badgeBind' => null, 'badgeTitle' => null, 'dense' => false, 'moduleKey' => null, 'showIf' => null])

{{-- Camalig sidebar (December 2026): 40px items with 9px corners. The active
     one is filled Camalig green with white text; the rest are body text that
     turns a pale green on hover. A count is a small amber badge, and a dot on
     the icon when the menu is collapsed. `dense` is still accepted. --}}
<a
    href="{{ $href }}"
    @if($active) aria-current="page" @endif
    class="group relative flex items-center gap-3 min-h-[40px] px-3 rounded-[9px] text-[14px] transition-colors duration-150
        {{ $active ? 'bg-brand-600 text-white font-bold' : 'text-ink-body font-medium hover:bg-brand-50 hover:text-ink' }}"
    :class="collapsed && 'justify-center px-0'"
    :title="collapsed ? (($store.lang.current === 'en' ? @js($labelEn ?? $label) : @js($label))) : ''"
    @if($showIf) x-show="{{ $showIf }}" x-cloak @elseif($moduleKey) x-show="$store.session.can('{{ $moduleKey }}')" x-cloak @endif
>
    <i data-lucide="{{ $icon }}" class="w-[18px] h-[18px] shrink-0 {{ $active ? 'text-white' : 'text-ink-muted group-hover:text-ink' }} transition-colors"></i>
    <span x-show="!collapsed" x-transition.opacity.duration.150ms class="flex-1 truncate" x-text="$store.lang.current === 'en' ? @js($labelEn ?? $label) : @js($label)">{{ $label }}</span>
    {{-- badgeBind: a live count (an Alpine expression), hidden while it is
         unknown or zero. --}}
    @if($badgeBind)
        <span x-show="{{ $badgeBind }}" x-cloak x-text="{{ $badgeBind }}" @if($badgeTitle) :title="{{ $badgeTitle }}" :aria-label="{{ $badgeTitle }}" @endif
            class="grid place-items-center font-extrabold bg-gold-400 text-ink"
            :class="collapsed ? 'absolute top-px right-1 min-w-[17px] h-[17px] px-1 rounded-full text-[10px] border-2 border-white' : 'ml-auto min-w-[22px] h-5 px-1.5 rounded-md text-[11px]'"></span>
    @elseif($badge)
        <span class="grid place-items-center font-extrabold bg-gold-400 text-ink"
            :class="collapsed ? 'absolute top-px right-1 min-w-[17px] h-[17px] px-1 rounded-full text-[10px] border-2 border-white' : 'ml-auto min-w-[22px] h-5 px-1.5 rounded-md text-[11px]'">{{ $badge }}</span>
    @endif
</a>
