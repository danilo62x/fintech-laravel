<x-layout.app>
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    {{-- Header with interpolated welcome --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-heading" x-text="$t('dashboard.title')"></h1>
        <p class="mt-1 text-sm text-muted" x-data x-text="$t('dashboard.welcome', { name: ($store.auth.user?.name || '').split(' ')[0] })"></p>
    </div>

    <div x-data="dashboardPage()">
        <div class="grid gap-6 lg:grid-cols-[1.2fr_1fr]">
            <div class="space-y-6">
                {{-- Balance card --}}
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-600 via-brand-500 to-brand-400 p-6 text-white shadow-theme-lg">
                    <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10"></div>
                    <div class="absolute -bottom-12 -left-6 h-36 w-36 rounded-full bg-white/5"></div>
                    <div class="relative flex items-start justify-between">
                        <div class="flex items-center gap-2 text-sm text-white/80">
                            <x-icon name="wallet" :size="16" /> <span x-text="$t('dashboard.totalBalance')"></span>
                        </div>
                        <button type="button" @click="$store.ui.toggleBalanceHidden()" :aria-label="$t('appNav.toggleBalance')"
                            class="flex h-9 w-9 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-white/25">
                            <template x-if="$store.ui.balanceHidden"><x-icon name="eye-off" :size="18" /></template>
                            <template x-if="!$store.ui.balanceHidden"><x-icon name="eye" :size="18" /></template>
                        </button>
                    </div>
                    <div class="relative mt-4">
                        <p class="text-3xl font-bold tabular-nums tracking-tight sm:text-4xl"
                            x-text="$store.ui.balanceHidden ? '••••••••' : $currency(total, 'BRL')"></p>
                        <p class="mt-2 inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-1 text-xs font-medium">
                            <span x-html="finIcon(changePercent >= 0 ? 'arrow-up-right' : 'arrow-down-left', 12, 2.4)"></span>
                            <span x-text="Math.abs(changePercent).toFixed(1) + '% '"></span> <span x-text="$t('dashboard.thisMonth')"></span>
                        </p>
                    </div>
                    <div class="relative mt-6 flex flex-wrap gap-2">
                        <a href="{{ route('app.transfer') }}" class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2 text-sm font-semibold text-brand-600 transition hover:bg-white/90">
                            <x-icon name="send" :size="16" /> <span x-text="$t('dashboard.actions.transfer')"></span>
                        </a>
                        <a href="{{ route('app.accounts') }}" class="inline-flex items-center gap-2 rounded-lg bg-white/15 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/25">
                            <x-icon name="plus" :size="16" /> <span x-text="$t('dashboard.actions.deposit')"></span>
                        </a>
                    </div>
                </div>

                {{-- KPIs --}}
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                        <div class="flex items-center justify-between">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-success-50 dark:bg-success-500/15">
                                <span class="text-success-600" x-html="finIcon('arrow-down-left', 20)"></span>
                            </div>
                            <span class="inline-flex items-center gap-1 rounded-full bg-success-50 px-2 py-0.5 text-xs font-medium text-success-600 dark:bg-success-500/15 dark:text-success-500">
                                <span x-html="finIcon('arrow-up-right', 12, 2.4)"></span> 8.2%
                            </span>
                        </div>
                        <p class="mt-4 text-sm text-muted" x-text="$t('dashboard.kpis.income')"></p>
                        <h4 class="mt-1 text-2xl font-bold tabular-nums text-heading" x-text="$currency(flow.income, 'BRL')"></h4>
                    </div>
                    <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                        <div class="flex items-center justify-between">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-error-50 dark:bg-error-500/15">
                                <span class="text-error-500" x-html="finIcon('arrow-up-right', 20)"></span>
                            </div>
                            <span class="inline-flex items-center gap-1 rounded-full bg-error-50 px-2 py-0.5 text-xs font-medium text-error-600 dark:bg-error-500/15 dark:text-error-500">
                                <span x-html="finIcon('arrow-down-left', 12, 2.4)"></span> 3.1%
                            </span>
                        </div>
                        <p class="mt-4 text-sm text-muted" x-text="$t('dashboard.kpis.expense')"></p>
                        <h4 class="mt-1 text-2xl font-bold tabular-nums text-heading" x-text="$currency(flow.expense, 'BRL')"></h4>
                    </div>
                </div>
            </div>

            {{-- Quick actions + accounts --}}
            <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                <h3 class="text-sm font-semibold text-heading" x-text="$t('dashboard.quickActions')"></h3>
                <div class="mt-4 grid grid-cols-2 gap-3">
                    @php($actions = [
                        ['href' => 'app.transfer', 'icon' => 'send', 'key' => 'transfer'],
                        ['href' => 'app.transactions', 'icon' => 'file-invoice', 'key' => 'pay'],
                        ['href' => 'app.accounts', 'icon' => 'plus-circle', 'key' => 'deposit'],
                        ['href' => 'app.invest', 'icon' => 'trending-up', 'key' => 'invest'],
                    ])
                    @foreach ($actions as $a)
                        <a href="{{ route($a['href']) }}"
                            class="flex flex-col items-center gap-2 rounded-xl border border-themed p-4 text-center transition hover:border-brand-300 hover:bg-brand-50/40 dark:hover:bg-brand-500/5">
                            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                <x-icon name="{{ $a['icon'] }}" :size="20" />
                            </span>
                            <span class="text-xs font-medium text-body" x-text="$t('dashboard.actions.{{ $a['key'] }}')"></span>
                        </a>
                    @endforeach
                </div>

                <h3 class="mt-6 text-sm font-semibold text-heading" x-text="$t('dashboard.accounts')"></h3>
                <div class="mt-3 space-y-2">
                    <template x-for="acc in accountsTop" :key="acc.id">
                        <x-fin.account-card account="acc" :balance="'acc.type === \'crypto\' ? cryptoVal : acc.balance'" />
                    </template>
                </div>
            </div>
        </div>

        {{-- Net worth + spending --}}
        <div class="mt-6 grid gap-6 lg:grid-cols-[1.5fr_1fr]">
            <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-heading" x-text="$t('dashboard.netWorth')"></h3>
                        <p class="text-xs text-muted" x-text="$currency(total, 'BRL')"></p>
                    </div>
                    <div class="flex rounded-lg border border-themed p-0.5">
                        <template x-for="p in ['week','month','year']" :key="p">
                            <button type="button" @click="setPeriod(p)"
                                class="rounded-md px-3 py-1 text-xs font-medium transition"
                                :class="period === p ? 'bg-brand-500 text-white' : 'text-muted hover:text-body'"
                                x-text="$t('dashboard.periods.' + p)"></button>
                        </template>
                    </div>
                </div>
                <div class="mt-4" x-ref="area"></div>
            </div>

            <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                <h3 class="text-sm font-semibold text-heading" x-text="$t('dashboard.spending')"></h3>
                <template x-if="spending.length === 0">
                    <p class="py-12 text-center text-sm text-muted" x-text="$t('common.noResults')"></p>
                </template>
                <div class="mt-2" x-ref="donut" x-show="spending.length > 0"></div>
            </div>
        </div>

        {{-- Recent transactions + crypto market --}}
        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-heading" x-text="$t('dashboard.recent')"></h3>
                    <a href="{{ route('app.transactions') }}" class="text-xs font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <div class="mt-3 space-y-1">
                    <template x-for="tx in recent" :key="tx.id">
                        <x-fin.transaction-row tx="tx" :showStatus="true" />
                    </template>
                </div>
            </div>

            <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-heading" x-text="$t('dashboard.market')"></h3>
                    <a href="{{ route('app.invest') }}" class="text-xs font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <div class="mt-3 space-y-1">
                    <template x-for="asset in movers" :key="asset.id">
                        <x-fin.asset-row asset="asset" />
                    </template>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function dashboardPage() {
                return {
                    period: 'month',
                    areaChart: null,
                    donutChart: null,
                    get accounts() { return this.$store.bank.accounts; },
                    get transactions() { return this.$store.bank.transactions; },
                    get holdings() { return this.$store.invest.holdings; },
                    get market() { return this.$store.invest.market; },
                    get cryptoVal() { return finHelpers.portfolioValue(this.holdings); },
                    get total() { return finHelpers.totalBalance(this.accounts, this.holdings); },
                    get flow() { return finHelpers.monthFlow(this.transactions); },
                    get spending() { return finHelpers.spendingByCategory(this.transactions); },
                    get accountsTop() { return this.accounts.slice(0, 3); },
                    get recent() { return finHelpers.sortByDateDesc(this.transactions).slice(0, 6); },
                    get movers() { return this.market.slice(0, 4); },
                    get series() { return (window.FIN.netWorth || {})[this.period] || []; },
                    get changePercent() {
                        const s = this.series;
                        return s.length > 1 ? ((s[s.length - 1].value - s[0].value) / s[0].value) * 100 : 0;
                    },
                    init() {
                        this.$nextTick(() => { this.renderArea(); this.renderDonut(); });
                        this.$watch('$store.ui.darkMode', () => { this.rebuild(); });
                        this.$watch('$store.ui.lang', () => { this.rebuild(); });
                    },
                    rebuild() {
                        if (this.areaChart) { this.areaChart.destroy(); this.areaChart = null; }
                        if (this.donutChart) { this.donutChart.destroy(); this.donutChart = null; }
                        this.renderArea(); this.renderDonut();
                    },
                    renderArea() {
                        const base = finChart.base();
                        const s = this.series;
                        this.areaChart = new ApexCharts(this.$refs.area, {
                            ...base,
                            chart: { ...base.chart, type: 'area', height: 280 },
                            colors: ['#465fff'],
                            series: [{ name: this.$t('dashboard.netWorth'), data: s.map(p => p.value) }],
                            xaxis: { type: 'datetime', categories: s.map(p => p.date), labels: { format: this.period === 'year' ? 'MMM' : 'dd/MM' } },
                            yaxis: { labels: { formatter: v => this.$store.ui ? finHelpers.formatCompact(v) : v } },
                            fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
                            tooltip: { ...base.tooltip, y: { formatter: v => finHelpers.formatCurrency(v, 'BRL') } },
                        });
                        this.areaChart.render();
                    },
                    renderDonut() {
                        if (this.spending.length === 0) return;
                        const base = finChart.base();
                        const colors = ['#465fff', '#12b76a', '#f79009', '#0ba5ec', '#f04438', '#7592ff', '#6ce9a6', '#fdb022'];
                        this.donutChart = new ApexCharts(this.$refs.donut, {
                            ...base,
                            chart: { ...base.chart, type: 'donut', height: 280 },
                            colors,
                            series: this.spending.map(s => s.amount),
                            labels: this.spending.map(s => this.$t('tx.categories.' + s.category)),
                            legend: { ...base.legend, position: 'bottom' },
                            stroke: { width: 0 },
                            plotOptions: { pie: { donut: { size: '68%' } } },
                            tooltip: { ...base.tooltip, y: { formatter: v => finHelpers.formatCurrency(v, 'BRL') } },
                        });
                        this.donutChart.render();
                    },
                    setPeriod(p) {
                        this.period = p;
                        if (this.areaChart) { this.areaChart.destroy(); this.areaChart = null; }
                        this.renderArea();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
