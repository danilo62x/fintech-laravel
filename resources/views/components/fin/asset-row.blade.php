@props([
    'asset' => 'asset', {{-- Alpine expression: market asset object --}}
    'click' => null,
])
{{-- Mirrors fintech/react components/fin/AssetRow.tsx --}}
<button type="button"
    @if ($click) @click="{{ $click }}" @endif
    class="flex w-full items-center gap-3 rounded-xl px-2 py-2.5 text-left transition hover:bg-gray-50 dark:hover:bg-white/5">
    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-warning-50 text-warning-600 dark:bg-warning-500/15"
        x-html="finIcon('coins', 16)"></span>
    <div class="min-w-0 flex-1">
        <p class="text-sm font-semibold text-heading" x-text="{{ $asset }}.symbol"></p>
        <p class="truncate text-xs text-muted" x-text="{{ $asset }}.name"></p>
    </div>
    <span class="hidden sm:block" x-html="finHelpers.sparklineSvg({{ $asset }}.sparkline, {{ $asset }}.change24h)"></span>
    <div class="w-24 text-right">
        <p class="text-sm font-semibold tabular-nums text-heading" x-text="$currency({{ $asset }}.price, 'BRL')"></p>
        <p class="text-xs font-medium tabular-nums" :class="finHelpers.deltaColor({{ $asset }}.change24h)" x-text="$percent({{ $asset }}.change24h)"></p>
    </div>
    @if ($click)<span class="text-gray-400" x-html="finIcon('tag', 16)" x-show="false"></span>@endif
</button>
