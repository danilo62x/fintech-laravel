@props([
    'account' => 'acc',  {{-- Alpine expression: account object --}}
    'balance' => null,    {{-- Alpine expression: override balance --}}
    'click' => null,
])
@php($value = $balance ?? ($account.'.balance'))
{{-- Mirrors fintech/react components/fin/AccountCard.tsx --}}
<button type="button"
    @if ($click) @click="{{ $click }}" @endif
    class="surface-card flex w-full items-center gap-4 rounded-2xl border p-4 text-left shadow-theme-sm transition hover:shadow-theme-md">
    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-white"
        :style="'background-color: ' + {{ $account }}.color"
        x-html="finIcon(finHelpers.accountTypeIcon({{ $account }}.type), 22)"></span>
    <div class="min-w-0 flex-1">
        <p class="truncate font-semibold text-heading" x-text="{{ $account }}.name"></p>
        <p class="truncate text-xs text-muted">
            <span x-text="$t('accounts.types.' + {{ $account }}.type)"></span> · <span x-text="finHelpers.maskTail({{ $account }}.number)"></span>
        </p>
    </div>
    <div class="text-right">
        <p class="font-bold tabular-nums text-heading"
            x-text="$store.ui.balanceHidden ? '••••' : $amount({{ $value }}, {{ $account }}.currency)"></p>
    </div>
</button>
