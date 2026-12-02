@props([
    'label',
    'labelEn' => null,
    'value' => null,
    'icon' => null,       {{-- legacy: still accepted; picks the object when `object` is not given --}}
    'color' => 'brand',   {{-- legacy: still accepted; picks the tone when `tone` is not given --}}
    'tone' => null,       {{-- brand | sky | deep | navy | violet | teal | gold | amber | rose --}}
    'object' => null,     {{-- people | document | tray | ring | stamp | calendar | flame | building | box | bell --}}
    'layout' => 'default',{{-- default (wide: object on the right) | compact (6-up grids: object faded into the corner) --}}
    'sublabel' => null,
    'sublabelEn' => null,
    'trend' => null,
    'trendDirection' => 'up',
    'delay' => 0,
    'valueBind' => null,
    'sublabelBind' => null,
    'sublabelShortBind' => null, {{-- the note for narrow cards: shown instead when the full note would not fit on one line --}}
    'href' => null,
    'highlight' => false, {{-- the first card of a dashboard row: a pale green card with a solid icon --}}
])

@php
    // Tone names (the old colour names still map onto them).
    $toneMap = [
        'brand' => 'brand', 'light' => 'sky', 'deep' => 'deep', 'slate' => 'navy',
        'purple' => 'violet', 'green' => 'teal', 'gold' => 'gold', 'orange' => 'amber', 'red' => 'rose',
    ];
    $tone = $tone ?? ($toneMap[$color] ?? 'brand');

    // Legacy icon names → object, so existing call sites render sensibly without edits.
    $objectMap = [
        'people'   => ['users', 'users-round', 'user', 'user-round-check', 'user-round-search', 'user-round-x', 'user-x', 'house', 'smile'],
        'document' => ['file-text', 'file-stack', 'clipboard-list', 'pencil-line', 'gallery-horizontal', 'flag', 'eye', 'eye-off'],
        'tray'     => ['inbox', 'file-clock', 'clock', 'loader', 'timer', 'search'],
        'ring'     => ['hand-heart', 'hand-coins', 'heart', 'shield-check', 'shield-half', 'shield-x', 'badge-check', 'wallet', 'triangle-alert', 'circle-x'],
        'stamp'    => ['package-check', 'circle-check', 'megaphone', 'banknote', 'receipt'],
        'calendar' => ['calendar-clock', 'calendar-check', 'calendar-days'],
        'flame'    => ['flame', 'siren'],
        'building' => ['building-2', 'building', 'school'],
        'box'      => ['package', 'boxes'],
        'bell'     => ['bell', 'bell-ring'],
    ];
    if (! $object) {
        $object = 'document';
        foreach ($objectMap as $name => $icons) {
            if (in_array($icon, $icons, true)) { $object = $name; break; }
        }
    }

    // Camalig KPI tile (December 2026): a white card, the label top left, a
    // tinted 32px icon square top right, the number at the bottom, and a
    // one-line note after a small dot in the tone. `highlight` paints the
    // card pale green with a solid icon (the first card of a row).
    $objectIcon = [
        'people' => 'users', 'document' => 'file-text', 'tray' => 'inbox', 'ring' => 'hand-heart',
        'stamp' => 'package-check', 'calendar' => 'calendar-clock', 'flame' => 'flame',
        'building' => 'building-2', 'box' => 'package', 'bell' => 'bell',
    ];
    $glyph = $icon ?: ($objectIcon[$object] ?? 'file-text');
    $cardClass = 'group kpi-e kpi-' . $tone . ($highlight ? ' kpi-hl' : '') . ' relative flex flex-col gap-1.5 min-h-[124px] h-full rounded-[14px] p-[18px] transition-[transform,box-shadow] duration-[220ms] hover:-translate-y-[2px] animate-fade-up';

    $tag = $href ? 'a' : 'div';
    $clickExpr = $attributes->get('@click') ?? $attributes->get('x-on:click');
    $needsKeyboard = ! $href && filled($clickExpr);
@endphp

<{{ $tag }}
    @if($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => $cardClass . ($href || $needsKeyboard ? ' cursor-pointer' : '')]) }}
    @if($needsKeyboard)
        tabindex="0"
        role="button"
        @keydown.enter.prevent="{{ $clickExpr }}"
        @keydown.space.prevent="{{ $clickExpr }}"
    @endif
    style="animation-delay: {{ $delay }}ms"
>
    <div class="flex items-start justify-between gap-2">
        <p class="text-[13px] font-medium leading-snug text-ink-body" x-text="$store.lang.current === 'en' ? @js($labelEn ?? $label) : @js($label)">{{ $label }}</p>
        <span aria-hidden="true" class="w-8 h-8 rounded-lg grid place-items-center shrink-0 {{ $highlight ? 'bg-[var(--k-main)] text-white' : 'bg-[var(--k-tint)] text-[var(--k-main)]' }}">
            <i data-lucide="{{ $glyph }}" class="w-[17px] h-[17px]"></i>
        </span>
    </div>
    <div class="mt-auto flex items-baseline gap-2 flex-wrap">
        {{-- Long values step down so a peso total like ₱1,284,500 stays on one line. --}}
        <p class="font-extrabold tracking-[-.02em] leading-none tabular-nums whitespace-nowrap text-ink text-[28px]"
            @if($valueBind)
                x-text="{{ $valueBind }}"
                :style="String({{ $valueBind }} ?? '').length > 9 ? 'font-size: 22px' : (String({{ $valueBind }} ?? '').length > 7 ? 'font-size: 25px' : '')"
            @elseif(mb_strlen((string) $value) > 9) style="font-size: 22px"
            @elseif(mb_strlen((string) $value) > 7) style="font-size: 25px"
            @endif>{{ $value }}</p>
        @if($trend)
            <span class="inline-flex items-center gap-1 text-xs font-bold rounded-md px-1.5 py-0.5 bg-brand-100 text-brand-800">
                <i data-lucide="{{ $trendDirection === 'up' ? 'trending-up' : 'trending-down' }}" class="w-3.5 h-3.5"></i>
                {{ $trend }}
            </span>
        @endif
    </div>
    {{-- The note: always one line; a long one ends in an ellipsis instead of wrapping. --}}
    @if($sublabelBind || $sublabel)
        <p class="flex items-center gap-1.5 min-w-0 text-[12px] font-medium leading-snug text-ink-muted">
            <span aria-hidden="true" class="w-1.5 h-1.5 rounded-full shrink-0 bg-[var(--k-main)]"></span>
            @if($sublabelBind && $sublabelShortBind)
                <span class="@container flex-1 min-w-0 flex">
                    <span class="min-w-0 truncate hidden @min-[128px]:inline" x-text="String(({{ $sublabelBind }}) ?? '').replace(/ · /g, '\u00a0· ')"></span>
                    <span class="min-w-0 truncate @min-[128px]:hidden" x-text="String(({{ $sublabelShortBind }}) ?? '')"></span>
                </span>
            @elseif($sublabelBind)
                <span class="min-w-0 truncate" x-text="String(({{ $sublabelBind }}) ?? '').replace(/ · /g, '\u00a0· ')"></span>
            @else
                <span class="min-w-0 truncate" x-text="$store.lang.current === 'en' ? @js($sublabelEn ?? $sublabel) : @js($sublabel)">{{ $sublabel }}</span>
            @endif
        </p>
    @endif
</{{ $tag }}>
