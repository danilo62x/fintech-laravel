@props([
    'card' => 'card', {{-- Alpine expression: card object --}}
])
{{-- Mirrors fintech/react components/fin/CreditCardVisual.tsx --}}
<div class="relative aspect-[1.586/1] w-full max-w-sm overflow-hidden rounded-2xl bg-gradient-to-br p-5 text-white shadow-theme-lg"
    :class="{{ $card }}.gradient + ({{ $card }}.status === 'locked' ? ' opacity-80 grayscale' : '')">
    <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-white/10"></div>
    <div class="absolute -bottom-10 -left-4 h-28 w-28 rounded-full bg-white/5"></div>

    <div class="relative flex items-start justify-between">
        <div class="flex items-center gap-2">
            <span class="text-white/90"><x-icon name="wallet" :size="20" /></span>
            <span class="text-xs font-medium uppercase tracking-wide text-white/80" x-text="$t('cards.kinds.' + {{ $card }}.kind)"></span>
        </div>
        <template x-if="{{ $card }}.status === 'locked'">
            <span class="inline-flex items-center gap-1 rounded-full bg-black/30 px-2 py-0.5 text-[10px] font-medium">
                <x-icon name="lock" :size="11" /> <span x-text="$t('cards.locked')"></span>
            </span>
        </template>
    </div>

    <div class="relative mt-6 h-7 w-10 rounded-md bg-gradient-to-br from-yellow-200 to-yellow-400 opacity-90"></div>

    <p class="relative mt-4 font-mono text-lg tracking-[0.2em]"
        x-text="$store.ui.balanceHidden ? '•••• •••• •••• ••••' : ('•••• •••• •••• ' + {{ $card }}.last4)"></p>

    <div class="relative mt-4 flex items-end justify-between">
        <div>
            <p class="text-[10px] uppercase text-white/60" x-text="$t('cards.holder')"></p>
            <p class="text-sm font-semibold tracking-wide" x-text="{{ $card }}.holder"></p>
        </div>
        <div class="text-right">
            <p class="text-[10px] uppercase text-white/60" x-text="$t('cards.expiry')"></p>
            <p class="text-sm font-semibold" x-text="{{ $card }}.expiry"></p>
        </div>
        <span class="text-base font-bold italic" x-text="{{ $card }}.brand === 'visa' ? 'VISA' : ({{ $card }}.brand === 'mastercard' ? 'Mastercard' : 'Elo')"></span>
    </div>
</div>
