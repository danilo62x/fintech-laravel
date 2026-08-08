{{-- Shared <head> contents + window.FIN bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Fintech — Banco Digital &amp; Cripto</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors fintech/react src/data + stores).
    window.FIN = {
        accounts: @json(\App\Support\FinData::accounts()),
        cards: @json(\App\Support\FinData::cards()),
        transactions: @json(\App\Support\FinData::transactions()),
        beneficiaries: @json(\App\Support\FinData::beneficiaries()),
        holdings: @json(\App\Support\FinData::holdings()),
        market: @json(\App\Support\FinData::market()),
        netWorth: @json(\App\Support\FinData::netWorth()),
        user: @json(session('user')),
    };
</script>
@stack('head')
