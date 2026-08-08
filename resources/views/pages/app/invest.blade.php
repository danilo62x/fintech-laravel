<x-layout.app>
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <x-app.page-header title="invest.title" subtitle="invest.subtitle"
        :crumbs="[['key' => 'appNav.dashboard', 'href' => route('dashboard')], ['key' => 'invest.title']]" />

    <div x-data="investPage()">
        {{-- KPIs --}}
        <div class="mb-6 grid gap-4 sm:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 dark:bg-brand-500/15"><span class="text-brand-500"><x-icon name="wallet" :size="20" /></span></div>
                <p class="mt-4 text-sm text-muted" x-text="$t('invest.kpis.value')"></p>
                <h4 class="mt-1 text-2xl font-bold tabular-nums text-heading" x-text="$currency(stats.value, 'BRL')"></h4>
            </div>
            <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-light-50 dark:bg-blue-light-500/15"><span class="text-blue-light-500"><x-icon name="coins" :size="20" /></span></div>
                <p class="mt-4 text-sm text-muted" x-text="$t('invest.kpis.invested')"></p>
                <h4 class="mt-1 text-2xl font-bold tabular-nums text-heading" x-text="$currency(stats.cost, 'BRL')"></h4>
            </div>
            <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                <div class="flex items-center justify-between">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl" :class="stats.pnl >= 0 ? 'bg-success-50 dark:bg-success-500/15' : 'bg-error-50 dark:bg-error-500/15'">
                        <span :class="stats.pnl >= 0 ? 'text-success-600' : 'text-error-500'" x-html="finIcon(stats.pnl >= 0 ? 'trending-up' : 'arrow-down-left', 20)"></span>
                    </div>
                    <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-medium"
                        :class="stats.pnl >= 0 ? 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' : 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500'"
                        x-text="$percent(stats.pnlPercent)"></span>
                </div>
                <p class="mt-4 text-sm text-muted" x-text="$t('invest.kpis.pnl')"></p>
                <h4 class="mt-1 text-2xl font-bold tabular-nums text-heading" x-text="$currency(stats.pnl, 'BRL')"></h4>
            </div>
        </div>

        {{-- Tabs --}}
        <div class="mb-4 flex gap-1 border-b border-themed">
            <button type="button" @click="setTab(0)" class="flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition"
                :class="tab === 0 ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-body'">
                <x-icon name="pie-chart" :size="16" /> <span x-text="$t('invest.tabs.portfolio')"></span>
            </button>
            <button type="button" @click="setTab(1)" class="flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition"
                :class="tab === 1 ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-body'">
                <x-icon name="bitcoin" :size="16" /> <span x-text="$t('invest.tabs.market')"></span>
            </button>
        </div>

        {{-- Portfolio tab --}}
        <div x-show="tab === 0" class="space-y-6">
            <div class="grid gap-6 lg:grid-cols-[1fr_1.4fr]">
                <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                    <h3 class="text-sm font-semibold text-heading" x-text="$t('invest.portfolio.allocation')"></h3>
                    <div class="mt-3" x-ref="donut"></div>
                </div>
                <div class="surface-card overflow-hidden rounded-2xl border shadow-theme-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-themed text-muted">
                                    <th class="px-5 py-3 font-medium" x-text="$t('invest.holdings.asset')"></th>
                                    <th class="px-5 py-3 font-medium" x-text="$t('invest.holdings.qty')"></th>
                                    <th class="hidden px-5 py-3 font-medium sm:table-cell" x-text="$t('invest.holdings.price')"></th>
                                    <th class="px-5 py-3 font-medium" x-text="$t('invest.holdings.value')"></th>
                                    <th class="px-5 py-3 font-medium" x-text="$t('invest.holdings.pnl')"></th>
                                    <th class="px-5 py-3 text-right font-medium" x-text="$t('invest.market.action')"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="h in holdings" :key="h.id">
                                    <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                        <td class="px-5 py-3">
                                            <div class="flex items-center gap-3">
                                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-50 text-brand-600 dark:bg-brand-500/15"
                                                    x-html="finIcon(h.assetClass === 'crypto' ? 'bitcoin' : (h.assetClass === 'fund' ? 'tag' : 'trending-up'), 16)"></span>
                                                <div>
                                                    <p class="font-semibold text-heading" x-text="h.symbol"></p>
                                                    <p class="text-xs text-muted" x-text="h.name"></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-5 py-3 tabular-nums text-body" x-text="h.quantity"></td>
                                        <td class="hidden px-5 py-3 tabular-nums text-body sm:table-cell" x-text="$currency(h.price, 'BRL')"></td>
                                        <td class="px-5 py-3 font-medium tabular-nums text-heading" x-text="$currency(finHelpers.holdingValue(h), 'BRL')"></td>
                                        <td class="px-5 py-3 font-medium tabular-nums" :class="finHelpers.deltaColor(finHelpers.holdingPnlPercent(h))" x-text="$percent(finHelpers.holdingPnlPercent(h))"></td>
                                        <td class="px-5 py-3 text-right">
                                            <button type="button" @click="openSell(h)" class="rounded-lg border border-themed px-3 py-1.5 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('invest.sell')"></button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Market tab --}}
        <div x-show="tab === 1">
            <div class="surface-card overflow-hidden rounded-2xl border">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed text-muted">
                                <th class="px-5 py-3 font-medium" x-text="$t('invest.market.asset')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('invest.market.price')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('invest.market.change')"></th>
                                <th class="hidden px-5 py-3 font-medium md:table-cell" x-text="$t('invest.market.cap')"></th>
                                <th class="hidden px-5 py-3 font-medium sm:table-cell" x-text="$t('invest.market.last24h')"></th>
                                <th class="px-5 py-3 text-right font-medium" x-text="$t('invest.market.action')"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="a in market" :key="a.id">
                                <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-white/5">
                                    <td class="px-5 py-3">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-warning-50 text-warning-600 dark:bg-warning-500/15" x-html="finIcon('coins', 16)"></span>
                                            <div><p class="font-semibold text-heading" x-text="a.symbol"></p><p class="text-xs text-muted" x-text="a.name"></p></div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3 font-medium tabular-nums text-heading" x-text="$currency(a.price, 'BRL')"></td>
                                    <td class="px-5 py-3 font-medium tabular-nums" :class="finHelpers.deltaColor(a.change24h)" x-text="$percent(a.change24h)"></td>
                                    <td class="hidden px-5 py-3 tabular-nums text-muted md:table-cell" x-text="$compact(a.marketCap)"></td>
                                    <td class="hidden px-5 py-3 sm:table-cell" x-html="finHelpers.sparklineSvg(a.sparkline, a.change24h)"></td>
                                    <td class="px-5 py-3 text-right">
                                        <button type="button" @click="openBuy(a)" class="rounded-lg bg-brand-500 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-brand-600" x-text="$t('invest.buy')"></button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Buy / sell modal --}}
        <div x-show="trade" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4" @keydown.escape.window="trade = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="trade = null"></div>
            <div x-show="trade" x-transition class="surface-card relative w-full max-w-md rounded-2xl border p-6 shadow-theme-xl">
                <div class="mb-4 flex items-start justify-between">
                    <h3 class="text-lg font-semibold text-heading"
                        x-text="trade && trade.kind === 'buy' ? $t('invest.buyTitle', { symbol: trade.asset.symbol }) : (trade ? $t('invest.sellTitle', { symbol: trade.holding.symbol }) : '')"></h3>
                    <button type="button" @click="trade = null" class="text-muted hover:text-heading"><x-icon name="x" :size="20" /></button>
                </div>

                <template x-if="trade && trade.kind === 'buy'">
                    <div class="space-y-3">
                        <p class="text-sm text-muted"><span x-text="$t('invest.price')"></span>: <span x-text="$currency(trade.asset.price, 'BRL')"></span></p>
                        <label class="block text-sm font-medium text-heading" x-text="$t('invest.buyAmount')"></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-muted">R$</span>
                            <input type="number" min="0" x-model="input" placeholder="0,00" class="focus-ring h-12 w-full rounded-lg border border-themed bg-transparent pl-10 pr-3 text-lg font-semibold tabular-nums text-heading" />
                        </div>
                        <p x-show="Number(input) > 0" class="text-xs text-muted" x-text="'≈ ' + finHelpers.formatCrypto(Number(input) / trade.asset.price, trade.asset.symbol)"></p>
                    </div>
                </template>
                <template x-if="trade && trade.kind === 'sell'">
                    <div class="space-y-3">
                        <p class="text-sm text-muted"><span x-text="$t('invest.available')"></span>: <span x-text="trade.holding.quantity + ' ' + trade.holding.symbol"></span></p>
                        <label class="block text-sm font-medium text-heading" x-text="$t('invest.sellQty')"></label>
                        <input type="number" min="0" step="any" x-model="input" placeholder="0" class="focus-ring h-12 w-full rounded-lg border border-themed bg-transparent px-3 text-lg font-semibold tabular-nums text-heading" />
                        <p x-show="Number(input) > 0" class="text-xs text-muted" x-text="'≈ ' + $currency(Number(input) * trade.holding.price, 'BRL')"></p>
                    </div>
                </template>

                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" @click="trade = null" class="rounded-lg border border-themed px-4 py-2 text-sm text-body" x-text="$t('common.cancel')"></button>
                    <button type="button" @click="submitTrade()" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.confirm')"></button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function investPage() {
                return {
                    tab: 0, trade: null, input: '', donutChart: null,
                    get holdings() { return this.$store.invest.holdings; },
                    get market() { return this.$store.invest.market; },
                    get stats() { return finHelpers.portfolioStats(this.holdings); },
                    get allocation() { return finHelpers.portfolioAllocation(this.holdings); },
                    init() {
                        this.$nextTick(() => this.renderDonut());
                        this.$watch('$store.ui.darkMode', () => this.rebuildDonut());
                        this.$watch('$store.ui.lang', () => this.rebuildDonut());
                    },
                    setTab(i) { this.tab = i; if (i === 0) this.$nextTick(() => this.rebuildDonut()); },
                    rebuildDonut() { if (this.donutChart) { this.donutChart.destroy(); this.donutChart = null; } this.renderDonut(); },
                    renderDonut() {
                        if (!this.$refs.donut || this.tab !== 0) return;
                        const base = finChart.base();
                        const alloc = this.allocation;
                        this.donutChart = new ApexCharts(this.$refs.donut, {
                            ...base,
                            chart: { ...base.chart, type: 'donut', height: 280 },
                            colors: ['#465fff', '#12b76a', '#f79009', '#0ba5ec', '#f04438', '#7592ff'],
                            series: alloc.map(a => a.value),
                            labels: alloc.map(a => a.label),
                            legend: { ...base.legend, position: 'bottom' },
                            stroke: { width: 0 },
                            plotOptions: { pie: { donut: { size: '68%' } } },
                            tooltip: { ...base.tooltip, y: { formatter: v => finHelpers.formatCurrency(v, 'BRL') } },
                        });
                        this.donutChart.render();
                    },
                    openBuy(asset) { this.trade = { kind: 'buy', asset }; this.input = ''; },
                    openSell(holding) { this.trade = { kind: 'sell', holding }; this.input = ''; },
                    submitTrade() {
                        const val = Number(this.input);
                        if (!(val > 0)) { this.$store.ui.notifyError(this.$t('invest.invalidAmount')); return; }
                        if (this.trade.kind === 'buy') {
                            this.$store.invest.buy(this.trade.asset.id, val);
                            this.$store.ui.notifySuccess(this.$t('invest.bought', { symbol: this.trade.asset.symbol }));
                        } else {
                            const ok = this.$store.invest.sell(this.trade.holding.id, val);
                            if (!ok) { this.$store.ui.notifyError(this.$t('invest.invalidQty')); return; }
                            this.$store.ui.notifySuccess(this.$t('invest.sold', { symbol: this.trade.holding.symbol }));
                        }
                        this.trade = null; this.input = '';
                        this.rebuildDonut();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
