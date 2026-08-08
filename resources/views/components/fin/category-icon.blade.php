@props([
    'category' => '', {{-- Alpine expression evaluating to the category string --}}
    'size' => 18,
])
{{-- Mirrors fintech/react components/fin/CategoryIcon.tsx --}}
<span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full"
    :class="finHelpers.categoryTone({{ $category }})"
    x-html="finIcon(finHelpers.categoryIcon({{ $category }}), {{ (int) $size }})"></span>
