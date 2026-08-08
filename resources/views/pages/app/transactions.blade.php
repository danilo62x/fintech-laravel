<x-layout.app>
    <x-app.page-header title="tx.title" subtitle="tx.subtitle"
        :crumbs="[['key' => 'appNav.dashboard', 'href' => route('dashboard')], ['key' => 'tx.title']]" />

    <div x-data="transactionsPage()" class="space-y-4">
        {{-- Filter bar --}}
        <div class="surface-card rounded-2xl border p-4 shadow-theme-sm">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="search" :size="18" /></span>
                    <input type="text" x-model="filters.query" @input="page = 1" :placeholder="$t('tx.searchPlaceholder')"
                        class="h-10 w-full rounded-lg border border-themed bg-transparent pl-10 pr-3 text-sm text-body focus-ring" />
                </div>
                <button type="button" @click="exportMock()"
                    class="inline-flex h-10 items-center justify-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                    <x-icon name="download" :size="16" /> <span x-text="$t('tx.export')"></span>
                </button>
            </div>
            <div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-6">
                <select x-model="filters.period" @change="page = 1" class="h-9 rounded-lg border border-themed bg-transparent px-2 text-xs text-body focus-ring">
                    <option value="all" x-text="$t('tx.filters.allPeriods')"></option>
                    <option value="7d" x-text="$t('tx.filters.last7')"></option>
                    <option value="30d" x-text="$t('tx.filters.last30')"></option>
                    <option value="90d" x-text="$t('tx.filters.last90')"></option>
                </select>
                <select x-model="filters.accountId" @change="page = 1" class="h-9 rounded-lg border border-themed bg-transparent px-2 text-xs text-body focus-ring">
                    <option value="" x-text="$t('tx.filters.allAccounts')"></option>
                    <template x-for="a in accounts" :key="a.id"><option :value="a.id" x-text="a.name"></option></template>
                </select>
                <select x-model="filters.category" @change="page = 1" class="h-9 rounded-lg border border-themed bg-transparent px-2 text-xs text-body focus-ring">
                    <option value="" x-text="$t('tx.filters.allCategories')"></option>
                    <template x-for="c in categories" :key="c"><option :value="c" x-text="$t('tx.categories.' + c)"></option></template>
                </select>
                <select x-model="filters.method" @change="page = 1" class="h-9 rounded-lg border border-themed bg-transparent px-2 text-xs text-body focus-ring">
                    <option value="" x-text="$t('tx.filters.allMethods')"></option>
                    <template x-for="m in methods" :key="m"><option :value="m" x-text="$t('tx.methods.' + m)"></option></template>
                </select>
                <select x-model="filters.status" @change="page = 1" class="h-9 rounded-lg border border-themed bg-transparent px-2 text-xs text-body focus-ring">
                    <option value="" x-text="$t('tx.filters.allStatuses')"></option>
                    <template x-for="s in statuses" :key="s"><option :value="s" x-text="$t('tx.statuses.' + s)"></option></template>
                </select>
                <button type="button" @click="reset()" class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                    <x-icon name="x" :size="14" /> <span x-text="$t('tx.filters.clear')"></span>
                </button>
            </div>
        </div>

        {{-- Empty state --}}
        <template x-if="filtered.length === 0">
            <div class="surface-card rounded-2xl border py-16 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800"><x-icon name="repeat" :size="26" /></span>
                <p class="mt-4 font-semibold text-heading" x-text="$t('tx.emptyTitle')"></p>
                <p class="mt-1 text-sm text-muted" x-text="$t('tx.emptyDesc')"></p>
            </div>
        </template>

        {{-- Table --}}
        <template x-if="filtered.length > 0">
            <div>
                <div class="surface-card overflow-hidden rounded-2xl border shadow-theme-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-themed text-xs uppercase text-muted">
                                <tr>
                                    <th class="px-5 py-3 font-medium" x-text="$t('tx.columns.description')"></th>
                                    <th class="hidden px-5 py-3 font-medium md:table-cell" x-text="$t('tx.columns.method')"></th>
                                    <th class="hidden px-5 py-3 font-medium sm:table-cell" x-text="$t('tx.columns.date')"></th>
                                    <th class="hidden px-5 py-3 font-medium lg:table-cell" x-text="$t('tx.columns.status')"></th>
                                    <th class="px-5 py-3 text-right font-medium" x-text="$t('tx.columns.amount')"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-themed">
                                <template x-for="tx in pageRows" :key="tx.id">
                                    <tr class="cursor-pointer transition hover:bg-gray-50 dark:hover:bg-white/5" @click="detail = tx">
                                        <td class="px-5 py-3">
                                            <div class="flex items-center gap-3">
                                                <x-fin.category-icon category="tx.category" />
                                                <div class="min-w-0">
                                                    <p class="truncate font-medium text-heading" x-text="tx.description"></p>
                                                    <p class="truncate text-xs text-muted" x-text="tx.counterparty"></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="hidden px-5 py-3 md:table-cell">
                                            <span class="rounded-md bg-gray-100 px-2 py-0.5 text-xs text-body dark:bg-gray-800" x-text="$t('tx.methods.' + tx.method)"></span>
                                        </td>
                                        <td class="hidden px-5 py-3 text-muted sm:table-cell" x-text="$date(tx.date)"></td>
                                        <td class="hidden px-5 py-3 lg:table-cell"><x-fin.status-pill status="tx.status" /></td>
                                        <td class="px-5 py-3 text-right"><x-fin.amount-text value="tx.amount" currency="tx.currency" /></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Pagination --}}
                <div class="mt-4 flex items-center justify-between" x-show="pageCount > 1">
                    <p class="text-xs text-muted" x-text="$t('common.showing', { from: (page-1)*pageSize+1, to: Math.min(page*pageSize, filtered.length), total: filtered.length })"></p>
                    <div class="flex gap-1">
                        <button type="button" @click="page = Math.max(1, page-1)" :disabled="page === 1"
                            class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-body disabled:opacity-40"><x-icon name="chevron-left" :size="16" /></button>
                        <button type="button" @click="page = Math.min(pageCount, page+1)" :disabled="page >= pageCount"
                            class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-body disabled:opacity-40"><x-icon name="chevron-right" :size="16" /></button>
                    </div>
                </div>
            </div>
        </template>

        {{-- Detail drawer --}}
        <div x-show="detail" x-cloak class="fixed inset-0 z-[60]" @keydown.escape.window="detail = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="detail = null"></div>
            <div x-show="detail" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                class="surface-card absolute right-0 top-0 flex h-full w-full max-w-md flex-col border-l p-6 shadow-theme-xl">
                <div class="mb-6 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="$t('tx.detail.title')"></h3>
                    <button type="button" @click="detail = null" class="text-muted hover:text-heading"><x-icon name="x" :size="20" /></button>
                </div>
                <template x-if="detail">
                    <div class="space-y-6">
                        <div class="flex flex-col items-center text-center">
                            <x-fin.category-icon category="detail.category" :size="24" />
                            <p class="mt-3 text-lg font-semibold text-heading" x-text="detail.description"></p>
                            <p class="mt-1 text-2xl font-bold tabular-nums" :class="detail.amount > 0 ? 'text-success-600 dark:text-success-500' : 'text-error-600 dark:text-error-500'" x-text="$signed(detail.amount, detail.currency)"></p>
                            <div class="mt-2"><x-fin.status-pill status="detail.status" /></div>
                        </div>
                        <dl class="space-y-3 rounded-xl border border-themed p-4 text-sm">
                            <div class="flex items-center justify-between gap-4"><dt class="text-muted" x-text="$t('tx.detail.counterparty')"></dt><dd class="text-right font-medium text-body" x-text="detail.counterparty"></dd></div>
                            <div class="flex items-center justify-between gap-4"><dt class="text-muted" x-text="$t('tx.columns.category')"></dt><dd class="text-right font-medium text-body" x-text="$t('tx.categories.' + detail.category)"></dd></div>
                            <div class="flex items-center justify-between gap-4"><dt class="text-muted" x-text="$t('tx.columns.method')"></dt><dd class="text-right font-medium text-body" x-text="$t('tx.methods.' + detail.method)"></dd></div>
                            <div class="flex items-center justify-between gap-4"><dt class="text-muted" x-text="$t('tx.detail.account')"></dt><dd class="text-right font-medium text-body" x-text="accountName(detail.accountId)"></dd></div>
                            <div class="flex items-center justify-between gap-4"><dt class="text-muted" x-text="$t('tx.columns.date')"></dt><dd class="text-right font-medium text-body" x-text="$datetime(detail.date)"></dd></div>
                            <div class="flex items-center justify-between gap-4"><dt class="text-muted" x-text="$t('tx.detail.id')"></dt><dd class="text-right font-medium text-body" x-text="detail.id"></dd></div>
                            <div class="flex items-center justify-between gap-4"><dt class="text-muted" x-text="$t('tx.detail.amount')"></dt><dd class="text-right font-medium text-body" x-text="$currency(Math.abs(detail.amount), 'BRL')"></dd></div>
                        </dl>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function transactionsPage() {
                return {
                    filters: { ...finHelpers.EMPTY_TX_FILTERS },
                    page: 1, pageSize: 10, detail: null,
                    categories: ['income','transfer','food','shopping','transport','housing','health','leisure','investment','crypto','bills'],
                    methods: ['pix','ted','boleto','card','crypto'],
                    statuses: ['completed','pending','failed'],
                    get accounts() { return this.$store.bank.accounts; },
                    get filtered() { return finHelpers.sortByDateDesc(finHelpers.filterTransactions(this.$store.bank.transactions, this.filters)); },
                    get pageCount() { return Math.max(1, Math.ceil(this.filtered.length / this.pageSize)); },
                    get pageRows() { return finHelpers.paginate(this.filtered, Math.min(this.page, this.pageCount), this.pageSize).rows; },
                    accountName(id) { const a = this.accounts.find(x => x.id === id); return a ? a.name : '—'; },
                    reset() { this.filters = { ...finHelpers.EMPTY_TX_FILTERS }; this.page = 1; },
                    exportMock() { this.$store.ui.notifySuccess(this.$t('tx.exported')); },
                };
            }
        </script>
    @endpush
</x-layout.app>
