# Digital Bank / Laravel

[Read in English](./README.md)

[![Licença: MIT](https://img.shields.io/badge/Licen%C3%A7a-MIT-blue.svg)](./LICENSE) ![Grátis](https://img.shields.io/badge/pre%C3%A7o-gr%C3%A1tis-brightgreen)

Front end de banco digital feito com Laravel 11, Blade, Alpine.js e Tailwind CSS v4. Ele junta um site de marketing do produto com uma área bancária autenticada: saldos das contas, cartões com limites e faturas, extrato de transações com filtros, fluxo de transferência com favorecidos, carteira de investimentos e configurações. Todos os números vêm de `app/Support/FinData.php`, então não há banco de dados para instalar e tudo roda a partir de um clone limpo.

Demonstração ao vivo: https://template.dev.br/preview/fintech-laravel/

## Páginas incluídas

15 rotas, definidas em `routes/web.php`:

- Home (`/`): landing do produto com hero, benefícios e prova social
- Recursos (`/recursos`): detalhamento de funcionalidades por área do produto
- Preços (`/precos`): comparativo dos planos de conta
- Sobre (`/sobre`) e Contato (`/contato`): páginas institucionais
- Login, Registro e Esqueci a senha: telas de autenticação
- Dashboard (`/app`): patrimônio, gráfico de evolução do saldo, gastos por categoria e movimentações recentes
- Contas (`/app/contas`): saldos de conta corrente e poupança, com histórico por conta
- Cartões (`/app/cartoes`): cartões físicos e virtuais, limites, fatura atual e ações do cartão
- Transações (`/app/transacoes`): extrato com busca e filtros de categoria, período e tipo
- Transferir (`/app/transferir`): transferência em etapas com escolha do favorecido, valor, revisão e comprovante
- Investimentos (`/app/investimentos`): posições da carteira, gráfico de alocação e cotações
- Configurações (`/app/configuracoes`): perfil, segurança, notificações, tema e idioma
- Not found: página 404

## Stack

- Laravel 11 sobre PHP 8.2 ou mais novo
- Tailwind CSS v4 via `@tailwindcss/vite`
- Templates Blade com layouts, componentes e slots
- Alpine.js 3.14 com o plugin collapse para o comportamento no cliente
- Vite 6 via `laravel-vite-plugin` 1.0
- ApexCharts 5 nos gráficos de saldo, gastos e alocação
- Autenticação fictícia por sessão, com middleware de rota
- i18n no cliente, lendo os dicionários de `resources/js/locales/` (en, es, pt-BR)
- PWA instalável: web manifest e service worker offline-first

## Requisitos

- PHP 8.2 ou mais novo
- Composer
- Node.js 18 ou mais novo

Não precisa de banco: a autenticação é fictícia e o `.env.example` usa os drivers `file` de sessão e cache.

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run dev        # Vite (deixe rodando)
php artisan serve  # http://localhost:8000
```

Credenciais de demonstração, definidas em `app/Support/MockUsers.php`:

- `cliente@banco.com` / `demo123`

Qualquer e-mail e senha não vazios entram; o par acima é a conta sugerida na tela de login e a dona dos dados de exemplo.

## Build de produção

```bash
npm run build
```

O Vite grava os assets com hash em `public/build/`. O deploy é igual ao de qualquer app Laravel 11: aponte o servidor web para `public/`.

## Estrutura do projeto

```
app/
├── Http/              controllers e o middleware de autenticação
└── Support/           FinData.php (contas, cartões, transações, posições) e MockUsers.php
resources/
├── css/               app.css (entrada Tailwind v4 com os tokens em @theme)
├── js/                app.js, i18n.js, pwa.js e locales/
└── views/
    ├── components/    componentes Blade (cards, tabelas, gráficos, campos)
    ├── layouts/       layouts público e do app
    └── pages/         páginas públicas e pages/app/ para a área bancária
routes/web.php         tabela de rotas
```

## Tema e personalização

O `resources/css/app.css` é a entrada CSS-first do Tailwind v4: importa o Tailwind, declara a variante dark e define os tokens de design em `@theme`, incluindo a fonte Outfit, a rampa da marca e os tokens de superfície `--tx-`. O modo escuro é uma classe no elemento raiz, alternada por uma store pequena do Alpine e persistida no `localStorage`. Para trocar a marca, altere a rampa e os valores `--tx-`.

## Internacionalização

Três idiomas em `resources/js/locales/`: inglês, espanhol e português do Brasil. O `resources/js/i18n.js` traduz cada nó `[data-i18n]` e guarda a escolha no `localStorage`. O texto escrito nas views Blade é o fallback, então uma chave sem tradução ainda renderiza. Moeda e datas seguem o idioma ativo.

## O mesmo sistema em outras stacks

O mesmo banco digital existe em cinco stacks, todas com as mesmas telas e a mesma identidade visual. Esta versão em Laravel é a gratuita; as versões React, Vue 3, Angular e HTML estático são pagas, em https://template.dev.br

## Apoie o projeto

Este template é gratuito e licenciado sob MIT. Se ele te poupar tempo, você pode apoiar o trabalho com uma doação em https://template.dev.br/doar?template=fintech-laravel

## Licença

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
