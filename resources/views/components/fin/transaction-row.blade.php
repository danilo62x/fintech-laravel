@props([
    'tx' => 'tx',          {{-- Alpine expression: the transaction object --}}
    'click' => null,        {{-- Alpine @click expression --}}
    'showStatus' => false,
])
{{-- Mirrors fintech/react components/fin/TransactionRow.tsx --}}
<button type="button"
    @if ($click) @click="{{ $click }}" @endif
    class="flex w-full items-center gap-3 rounded-xl px-2 py-2.5 text-left transition hover:bg-gray-50 dark:hover:bg-white/5">
    <x-fin.category-icon :category="$tx.'.category'" />
    <div class="min-w-0 flex-1">
        <p class="truncate text-sm font-medium text-heading" x-text="{{ $tx }}.description"></p>
        <p class="truncate text-xs text-muted">
            <span x-text="$t('tx.categories.' + {{ $tx }}.category)"></span> · <span x-text="$date({{ $tx }}.date)"></span>
        </p>
    </div>
    <div class="flex flex-col items-end gap-1">
        <x-fin.amount-text :value="$tx.'.amount'" :currency="$tx.'.currency'" />
        @if ($showStatus)
            <template x-if="{{ $tx }}.status !== 'completed'">
                <span><x-fin.status-pill :status="$tx.'.status'" /></span>
            </template>
        @endif
    </div>
</button>
