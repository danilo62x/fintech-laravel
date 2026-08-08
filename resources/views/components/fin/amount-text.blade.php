@props([
    'value' => '0',       {{-- Alpine expression: numeric amount --}}
    'currency' => "'BRL'", {{-- Alpine expression: currency code --}}
])
{{-- Mirrors fintech/react components/fin/AmountText.tsx --}}
<span class="font-semibold tabular-nums"
    :class="({{ $value }}) > 0 ? 'text-success-600 dark:text-success-500' : (({{ $value }}) < 0 ? 'text-error-600 dark:text-error-500' : 'text-body')"
    x-text="$signed({{ $value }}, {{ $currency }})"></span>
