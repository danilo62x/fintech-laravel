# Digital Bank / Laravel

[Leia em português](./README.pt-BR.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](./LICENSE) ![Free](https://img.shields.io/badge/price-free-brightgreen)

A digital banking front end built with Laravel 11, Blade, Alpine.js and Tailwind CSS v4. It pairs a marketing site for the product with an authenticated banking area: account balances, cards with limits and invoices, a transaction statement with filters, a transfer flow with beneficiaries, an investment portfolio and settings. All figures come from `app/Support/FinData.php`, so there is no database to install and the whole thing runs from a fresh clone.

Live preview: https://template.dev.br/preview/fintech-laravel/

## Pages included

15 routes, defined in `routes/web.php`:

- Home (`/`): product landing page with hero, benefits and social proof
- Features (`/recursos`): capability breakdown by product area
- Pricing (`/precos`): account plan comparison
- About (`/sobre`) and Contact (`/contato`): institutional pages
- Login, Register and Forgot password: authentication screens
- Dashboard (`/app`): net worth, balance evolution chart, spend by category and recent movements
- Accounts (`/app/contas`): checking and savings balances with per-account history
- Cards (`/app/cartoes`): physical and virtual cards, limits, current invoice and card actions
- Transactions (`/app/transacoes`): statement with search, category, period and type filters
- Transfer (`/app/transferir`): multi-step transfer with beneficiary pick, amount, review and receipt
- Investments (`/app/investimentos`): portfolio positions, allocation chart and market quotes
- Settings (`/app/configuracoes`): profile, security, notifications, theme and language
- Not found: 404 page

## Tech stack

- Laravel 11 on PHP 8.2 or newer
- Tailwind CSS v4 through `@tailwindcss/vite`
- Blade templates with layouts, components and slots
- Alpine.js 3.14 with the collapse plugin for client-side behaviour
- Vite 6 through `laravel-vite-plugin` 1.0
- ApexCharts 5 for the balance, spend and allocation charts
- Session-based mock auth with a route middleware
- Client-side i18n reading dictionaries from `resources/js/locales/` (en, es, pt-BR)
- Installable PWA: web manifest plus an offline-first service worker

## Requirements

- PHP 8.2 or newer
- Composer
- Node.js 18 or newer

No database is needed: auth is mocked and `.env.example` uses the `file` session and cache drivers.

## Getting started

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run dev        # Vite asset server (keep running)
php artisan serve  # app at http://localhost:8000
```

Demo credentials, defined in `app/Support/MockUsers.php`:

- `cliente@banco.com` / `demo123`

Any non-empty email and password logs in; the pair above is the account suggested on the login screen and the one the seed data belongs to.

## Build for production

```bash
npm run build
```

Vite writes hashed assets to `public/build/`. Deploy it as any Laravel 11 app, pointing the web server at `public/`.

## Project structure

```
app/
├── Http/              controllers and the auth middleware
└── Support/           FinData.php (accounts, cards, transactions, holdings) and MockUsers.php
resources/
├── css/               app.css (Tailwind v4 entry with @theme tokens)
├── js/                app.js, i18n.js, pwa.js and locales/
└── views/
    ├── components/    Blade components (cards, tables, charts, form fields)
    ├── layouts/       public and app layouts
    └── pages/         public pages plus pages/app/ for the banking area
routes/web.php         route table
```

## Theming and customization

`resources/css/app.css` is the Tailwind v4 CSS-first entry point: it imports Tailwind, declares the dark variant and defines the design tokens inside `@theme`, including the Outfit font family, the brand color ramp and the `--tx-` surface tokens. Dark mode is a class on the root element, toggled by a small Alpine store and persisted in `localStorage`. To rebrand, change the brand ramp and the `--tx-` values.

## Internationalization

Three locales ship in `resources/js/locales/`: English, Spanish and Brazilian Portuguese. `resources/js/i18n.js` translates every `[data-i18n]` node and stores the choice in `localStorage`. The text written in the Blade views is the fallback, so an untranslated key still renders. Currency and dates follow the active locale.

## The same system in other stacks

The same digital bank exists in five stacks, all sharing the screens and the visual identity. This Laravel build is the free one; the React, Vue 3, Angular and static HTML builds are paid, at https://template.dev.br

## Support this project

This template is free and MIT licensed. If it saves you time, you can support the work with a donation at https://template.dev.br/doar?template=fintech-laravel

## License

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
