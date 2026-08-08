@php($features = [
    ['icon' => 'bank', 'key' => 'account'],
    ['icon' => 'credit-card', 'key' => 'card'],
    ['icon' => 'pix', 'key' => 'pix'],
    ['icon' => 'bitcoin', 'key' => 'crypto'],
    ['icon' => 'trending-up', 'key' => 'invest'],
    ['icon' => 'shield-check', 'key' => 'security'],
    ['icon' => 'smartphone', 'key' => 'mobile'],
    ['icon' => 'globe', 'key' => 'global'],
    ['icon' => 'qr', 'key' => 'pay'],
])
<x-layout.public>
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8" x-data>
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-title-md font-bold text-heading" x-text="$t('features.title')"></h1>
            <p class="mt-4 text-muted" x-text="$t('features.subtitle')"></p>
        </div>

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($features as $f)
                <div class="surface-card rounded-2xl border p-6 shadow-theme-sm transition hover:shadow-theme-md">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="{{ $f['icon'] }}" :size="24" />
                    </span>
                    <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('landing.features.items.{{ $f['key'] }}.title')"></h3>
                    <p class="mt-2 text-sm text-muted" x-text="$t('landing.features.items.{{ $f['key'] }}.desc')"></p>
                </div>
            @endforeach
        </div>

        <div class="mt-14 flex justify-center">
            <a href="{{ route('register') }}" class="inline-flex h-12 items-center gap-2 rounded-lg bg-brand-500 px-7 text-sm font-semibold text-white transition hover:bg-brand-600">
                <x-icon name="wallet" :size="18" /> <span x-text="$t('landing.hero.ctaPrimary')"></span>
            </a>
        </div>
    </section>
</x-layout.public>
