<?php

namespace App\Support;

/**
 * Canonical mock data for the Fintech / digital-bank + crypto template —
 * mirrors fintech/react src/data/{mock,query}.ts + lib/format.ts.
 *
 * Raw values (account names, numbers, transaction descriptions, amounts) live
 * here; human labels render via the JS i18n bundle (account types, tx
 * categories/methods/statuses). The resolved arrays are serialized into the
 * page (window.FIN) so the Alpine stores read the same source:
 *   fin-bank   -> accounts / cards / transactions / beneficiaries / draft
 *   fin-invest -> holdings / market
 * Totals / portfolio / filtering logic also lives in JS (window.finHelpers).
 */
class FinData
{
    /** Build an ISO datetime `n` days ago at the given hour/minute. */
    private static function daysAgo(int $n, int $hour = 10, int $min = 0): string
    {
        $d = new \DateTime();
        $d->modify("-{$n} days");
        $d->setTime($hour, $min, 0);
        return $d->format('Y-m-d\TH:i:s.000\Z');
    }

    // ── Accounts ──────────────────────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function accounts(): array
    {
        return [
            ['id' => 'acc-checking', 'type' => 'checking', 'name' => 'Conta Corrente', 'number' => '0001 / 12345-6', 'balance' => 18432.75, 'currency' => 'BRL', 'color' => '#465fff'],
            ['id' => 'acc-savings', 'type' => 'savings', 'name' => 'Poupança', 'number' => '0001 / 98765-4', 'balance' => 42150.0, 'currency' => 'BRL', 'color' => '#12b76a'],
            ['id' => 'acc-usd', 'type' => 'checking', 'name' => 'Conta Global (USD)', 'number' => '0002 / 55512-0', 'balance' => 3120.4, 'currency' => 'USD', 'color' => '#0ba5ec'],
            ['id' => 'acc-crypto', 'type' => 'crypto', 'name' => 'Carteira Cripto', 'number' => '0x7a3f…9C21', 'balance' => 0, 'currency' => 'BRL', 'color' => '#f79009'],
        ];
    }

    // ── Cards ─────────────────────────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function cards(): array
    {
        return [
            ['id' => 'card-1', 'kind' => 'physical', 'brand' => 'visa', 'holder' => 'CLIENTE BANCO', 'last4' => '4821', 'expiry' => '08/29', 'limit' => 12000, 'invoice' => 3284.51, 'status' => 'active', 'gradient' => 'from-brand-600 via-brand-500 to-brand-400', 'accountId' => 'acc-checking'],
            ['id' => 'card-2', 'kind' => 'virtual', 'brand' => 'mastercard', 'holder' => 'CLIENTE BANCO', 'last4' => '0096', 'expiry' => '03/28', 'limit' => 5000, 'invoice' => 742.0, 'status' => 'active', 'gradient' => 'from-gray-900 via-gray-800 to-gray-700', 'accountId' => 'acc-checking'],
            ['id' => 'card-3', 'kind' => 'physical', 'brand' => 'elo', 'holder' => 'CLIENTE BANCO', 'last4' => '7510', 'expiry' => '11/27', 'limit' => 8000, 'invoice' => 0, 'status' => 'locked', 'gradient' => 'from-emerald-600 via-teal-600 to-cyan-600', 'accountId' => 'acc-savings'],
        ];
    }

    // ── Beneficiaries ─────────────────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function beneficiaries(): array
    {
        return [
            ['id' => 'ben-1', 'name' => 'Mariana Lopes', 'kind' => 'pix', 'bank' => 'Banco Digital', 'key' => 'mariana@email.com'],
            ['id' => 'ben-2', 'name' => 'João Carvalho', 'kind' => 'pix', 'bank' => 'Nubank', 'key' => '+55 11 99876-5432'],
            ['id' => 'ben-3', 'name' => 'Aluguel Imóvel', 'kind' => 'bank', 'bank' => 'Itaú', 'key' => 'Ag 1234 / CC 56789-0'],
            ['id' => 'ben-4', 'name' => 'Beatriz Santos', 'kind' => 'pix', 'bank' => 'Inter', 'key' => '123.456.789-09'],
            ['id' => 'ben-5', 'name' => 'Tech Solutions LTDA', 'kind' => 'bank', 'bank' => 'Bradesco', 'key' => 'Ag 0456 / CC 11223-3'],
            ['id' => 'ben-6', 'name' => 'Rafael Almeida', 'kind' => 'pix', 'bank' => 'Banco Digital', 'key' => 'rafael.almeida@email.com'],
            ['id' => 'ben-7', 'name' => 'Carteira BTC fria', 'kind' => 'crypto', 'bank' => 'Carteira', 'key' => 'bc1q…f8a2', 'asset' => 'BTC'],
            ['id' => 'ben-8', 'name' => 'Carteira ETH (MetaMask)', 'kind' => 'crypto', 'bank' => 'Carteira', 'key' => '0x4e…7b91', 'asset' => 'ETH'],
        ];
    }

    // ── Transactions ──────────────────────────────────────────────────────

    private static int $txSeq = 0;

    /** @return array<string,mixed> */
    private static function tx(string $description, string $category, float $amount, string $currency, string $date, string $status, string $method, string $accountId, string $counterparty): array
    {
        return [
            'id' => 'tx-'.(++self::$txSeq),
            'description' => $description,
            'category' => $category,
            'amount' => $amount,
            'currency' => $currency,
            'date' => $date,
            'status' => $status,
            'method' => $method,
            'accountId' => $accountId,
            'counterparty' => $counterparty,
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function transactions(): array
    {
        self::$txSeq = 0;
        $a = self::daysAgo(...);

        return [
            self::tx('Salário — Tech Solutions', 'income', 9800, 'BRL', $a(1, 8), 'completed', 'ted', 'acc-checking', 'Tech Solutions LTDA'),
            self::tx('Mercado Pão de Açúcar', 'food', -287.45, 'BRL', $a(1, 19, 12), 'completed', 'card', 'acc-checking', 'Pão de Açúcar'),
            self::tx('Pix para Mariana Lopes', 'transfer', -150, 'BRL', $a(1, 21), 'completed', 'pix', 'acc-checking', 'Mariana Lopes'),
            self::tx('Uber', 'transport', -32.9, 'BRL', $a(2, 9, 5), 'completed', 'card', 'acc-checking', 'Uber do Brasil'),
            self::tx('Compra Bitcoin', 'crypto', -2000, 'BRL', $a(2, 14), 'completed', 'crypto', 'acc-crypto', 'Corretora Cripto'),
            self::tx('Starbucks', 'food', -24.5, 'BRL', $a(2, 16, 40), 'completed', 'card', 'acc-checking', 'Starbucks'),
            self::tx('Netflix', 'leisure', -55.9, 'BRL', $a(3, 3), 'completed', 'card', 'acc-checking', 'Netflix'),
            self::tx('Pix recebido — João Carvalho', 'income', 480, 'BRL', $a(3, 11, 30), 'completed', 'pix', 'acc-checking', 'João Carvalho'),
            self::tx('Boleto — Conta de luz', 'bills', -218.34, 'BRL', $a(3, 13), 'completed', 'boleto', 'acc-checking', 'Enel'),
            self::tx('Farmácia Drogasil', 'health', -96.7, 'BRL', $a(4, 18, 20), 'completed', 'card', 'acc-checking', 'Drogasil'),
            self::tx('Amazon — Eletrônicos', 'shopping', -649, 'BRL', $a(4, 20), 'completed', 'card', 'acc-checking', 'Amazon'),
            self::tx('Transferência p/ Poupança', 'transfer', -1500, 'BRL', $a(5, 9), 'completed', 'ted', 'acc-checking', 'Poupança'),
            self::tx('Rendimento Poupança', 'income', 187.42, 'BRL', $a(5, 0, 1), 'completed', 'ted', 'acc-savings', 'Banco Digital'),
            self::tx('iFood', 'food', -78.2, 'BRL', $a(5, 20, 15), 'completed', 'pix', 'acc-checking', 'iFood'),
            self::tx('Posto Shell', 'transport', -210, 'BRL', $a(6, 8, 50), 'completed', 'card', 'acc-checking', 'Shell'),
            self::tx('Boleto — Internet Vivo', 'bills', -129.9, 'BRL', $a(6, 12), 'completed', 'boleto', 'acc-checking', 'Vivo Fibra'),
            self::tx('Compra Ethereum', 'crypto', -1200, 'BRL', $a(7, 15), 'completed', 'crypto', 'acc-crypto', 'Corretora Cripto'),
            self::tx('Spotify', 'leisure', -21.9, 'BRL', $a(7, 4), 'completed', 'card', 'acc-checking', 'Spotify'),
            self::tx('Pix — Beatriz Santos', 'transfer', -320, 'BRL', $a(8, 17), 'completed', 'pix', 'acc-checking', 'Beatriz Santos'),
            self::tx('Restaurante Outback', 'food', -198.6, 'BRL', $a(8, 21, 30), 'completed', 'card', 'acc-checking', 'Outback'),
            self::tx('Aporte Tesouro Direto', 'investment', -1000, 'BRL', $a(9, 10), 'completed', 'ted', 'acc-checking', 'Tesouro Nacional'),
            self::tx('Academia SmartFit', 'health', -109.9, 'BRL', $a(10, 7), 'completed', 'card', 'acc-checking', 'SmartFit'),
            self::tx('Aluguel Imóvel', 'housing', -2400, 'BRL', $a(10, 9, 15), 'completed', 'boleto', 'acc-checking', 'Imobiliária Central'),
            self::tx('Freelance — projeto web', 'income', 3500, 'BRL', $a(11, 16), 'completed', 'pix', 'acc-checking', 'Cliente XPTO'),
            self::tx('Magazine Luiza', 'shopping', -389.9, 'BRL', $a(12, 14, 40), 'completed', 'card', 'acc-checking', 'Magalu'),
            self::tx('Cinema Cinemark', 'leisure', -64, 'BRL', $a(13, 20), 'completed', 'card', 'acc-checking', 'Cinemark'),
            self::tx('Padaria do Bairro', 'food', -38.7, 'BRL', $a(14, 8, 10), 'completed', 'pix', 'acc-checking', 'Padaria do Bairro'),
            self::tx('99 Táxi', 'transport', -27.5, 'BRL', $a(15, 22), 'completed', 'card', 'acc-checking', '99'),
            self::tx('Boleto — Condomínio', 'housing', -680, 'BRL', $a(16, 9), 'completed', 'boleto', 'acc-checking', 'Condomínio Vista Verde'),
            self::tx('Venda Solana', 'crypto', 540, 'BRL', $a(17, 11), 'completed', 'crypto', 'acc-crypto', 'Corretora Cripto'),
            self::tx('Consulta dentista', 'health', -250, 'BRL', $a(18, 15, 30), 'completed', 'pix', 'acc-checking', 'Clínica Sorriso'),
            self::tx('Zara', 'shopping', -459.8, 'BRL', $a(19, 17), 'completed', 'card', 'acc-checking', 'Zara'),
            self::tx('Salário — Tech Solutions', 'income', 9800, 'BRL', $a(20, 8), 'completed', 'ted', 'acc-checking', 'Tech Solutions LTDA'),
            self::tx('Mercado Livre', 'shopping', -154.3, 'BRL', $a(21, 12), 'completed', 'card', 'acc-checking', 'Mercado Livre'),
            self::tx('Uber Eats', 'food', -52.4, 'BRL', $a(22, 20, 50), 'completed', 'pix', 'acc-checking', 'Uber Eats'),
            self::tx('Compra USDT', 'crypto', -800, 'BRL', $a(23, 13), 'completed', 'crypto', 'acc-crypto', 'Corretora Cripto'),
            // recent pending / failed for status variety
            self::tx('Pix agendado — Rafael Almeida', 'transfer', -260, 'BRL', $a(0, 9), 'pending', 'pix', 'acc-checking', 'Rafael Almeida'),
            self::tx('Boleto — IPTU parcela', 'bills', -312.18, 'BRL', $a(0, 10, 30), 'pending', 'boleto', 'acc-checking', 'Prefeitura'),
            self::tx('TED — Tech Solutions LTDA', 'transfer', -5000, 'BRL', $a(2, 11), 'failed', 'ted', 'acc-checking', 'Tech Solutions LTDA'),
            self::tx('Compra na App Store', 'leisure', -19.9, 'BRL', $a(4, 23), 'failed', 'card', 'acc-checking', 'Apple'),
            self::tx('Cashback compras', 'income', 42.18, 'BRL', $a(6, 6), 'completed', 'pix', 'acc-checking', 'Programa Pontos'),
        ];
    }

    // ── Holdings (portfolio) ──────────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    public static function holdings(): array
    {
        return [
            ['id' => 'h-btc', 'symbol' => 'BTC', 'name' => 'Bitcoin', 'assetClass' => 'crypto', 'quantity' => 0.0412, 'avgPrice' => 312000, 'price' => 358420, 'change24h' => 1.84],
            ['id' => 'h-eth', 'symbol' => 'ETH', 'name' => 'Ethereum', 'assetClass' => 'crypto', 'quantity' => 0.85, 'avgPrice' => 16800, 'price' => 18250, 'change24h' => -0.92],
            ['id' => 'h-sol', 'symbol' => 'SOL', 'name' => 'Solana', 'assetClass' => 'crypto', 'quantity' => 12, 'avgPrice' => 720, 'price' => 845, 'change24h' => 4.31],
            ['id' => 'h-petr', 'symbol' => 'PETR4', 'name' => 'Petrobras PN', 'assetClass' => 'stock', 'quantity' => 120, 'avgPrice' => 36.2, 'price' => 38.94, 'change24h' => 0.74],
            ['id' => 'h-vale', 'symbol' => 'VALE3', 'name' => 'Vale ON', 'assetClass' => 'stock', 'quantity' => 80, 'avgPrice' => 64.5, 'price' => 61.2, 'change24h' => -1.35],
            ['id' => 'h-fund', 'symbol' => 'IVVB11', 'name' => 'iShares S&P 500 FII', 'assetClass' => 'fund', 'quantity' => 25, 'avgPrice' => 295, 'price' => 332.7, 'change24h' => 0.41],
        ];
    }

    // ── Crypto market ─────────────────────────────────────────────────────

    /** Build a sparkline of `n` points trending toward `change` percent. */
    private static function spark(float $base, float $change, int $n = 24): array
    {
        $out = [];
        for ($i = 0; $i < $n; $i++) {
            $t = $i / ($n - 1);
            $trend = $base * (1 + ($change / 100) * $t);
            $noise = $base * 0.012 * sin($i * 1.7) * (1 - $t * 0.4);
            $out[] = round(($trend + $noise) * 100) / 100;
        }
        return $out;
    }

    /** @return list<array<string,mixed>> */
    public static function market(): array
    {
        return [
            ['id' => 'm-btc', 'symbol' => 'BTC', 'name' => 'Bitcoin', 'price' => 358420, 'change24h' => 1.84, 'marketCap' => 7.02e12, 'sparkline' => self::spark(352000, 1.84)],
            ['id' => 'm-eth', 'symbol' => 'ETH', 'name' => 'Ethereum', 'price' => 18250, 'change24h' => -0.92, 'marketCap' => 2.19e12, 'sparkline' => self::spark(18420, -0.92)],
            ['id' => 'm-sol', 'symbol' => 'SOL', 'name' => 'Solana', 'price' => 845, 'change24h' => 4.31, 'marketCap' => 3.98e11, 'sparkline' => self::spark(810, 4.31)],
            ['id' => 'm-usdt', 'symbol' => 'USDT', 'name' => 'Tether', 'price' => 5.42, 'change24h' => 0.02, 'marketCap' => 6.1e11, 'sparkline' => self::spark(5.42, 0.02)],
            ['id' => 'm-bnb', 'symbol' => 'BNB', 'name' => 'BNB', 'price' => 3120, 'change24h' => 2.15, 'marketCap' => 4.5e11, 'sparkline' => self::spark(3055, 2.15)],
            ['id' => 'm-ada', 'symbol' => 'ADA', 'name' => 'Cardano', 'price' => 3.18, 'change24h' => -2.47, 'marketCap' => 1.12e11, 'sparkline' => self::spark(3.26, -2.47)],
            ['id' => 'm-xrp', 'symbol' => 'XRP', 'name' => 'XRP', 'price' => 3.05, 'change24h' => 5.62, 'marketCap' => 1.74e11, 'sparkline' => self::spark(2.89, 5.62)],
            ['id' => 'm-doge', 'symbol' => 'DOGE', 'name' => 'Dogecoin', 'price' => 0.92, 'change24h' => -3.18, 'marketCap' => 1.33e11, 'sparkline' => self::spark(0.95, -3.18)],
        ];
    }

    // ── Net worth time series ─────────────────────────────────────────────

    /** @return list<array<string,mixed>> */
    private static function series(int $points, float $start, float $end, string $step): array
    {
        $out = [];
        for ($i = 0; $i < $points; $i++) {
            $t = $i / ($points - 1);
            $value = $start + ($end - $start) * $t;
            $wobble = ($start + $end) / 2 * 0.018 * sin($i * 1.3);
            $d = new \DateTime();
            if ($step === 'day') {
                $d->modify('-'.($points - 1 - $i).' days');
            } else {
                $d->modify('-'.($points - 1 - $i).' months');
            }
            $out[] = ['date' => $d->format('Y-m-d'), 'value' => round($value + $wobble)];
        }
        return $out;
    }

    /** @return array<string,mixed> */
    public static function netWorth(): array
    {
        return [
            'week' => self::series(7, 96800, 105200, 'day'),
            'month' => self::series(30, 88400, 105200, 'day'),
            'year' => self::series(12, 61500, 105200, 'month'),
        ];
    }
}
