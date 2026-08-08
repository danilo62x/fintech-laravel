@props([
    'status' => '', {{-- Alpine expression: tx status string --}}
])
@php($colors = [
    'success' => 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
    'warning' => 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
    'error' => 'bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-500',
])
{{-- Mirrors fintech/react components/fin/StatusPill.tsx --}}
<span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-medium"
    :class="{
        'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500': finHelpers.statusPill({{ $status }}).color === 'success',
        'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500': finHelpers.statusPill({{ $status }}).color === 'warning',
        'bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-500': finHelpers.statusPill({{ $status }}).color === 'error',
    }">
    <span x-html="finIcon(finHelpers.statusPill({{ $status }}).icon, 12)"></span>
    <span x-text="$t('tx.statuses.' + ({{ $status }}))"></span>
</span>
