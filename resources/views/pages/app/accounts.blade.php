<x-layout.app>
    <x-app.page-header title="accounts.title" subtitle="accounts.subtitle"
        :crumbs="[['key' => 'appNav.dashboard', 'href' => route('dashboard')], ['key' => 'accounts.title']]" />

    <div x-data="accountsPage()">
        <div class="grid gap-4 sm:grid-cols-2">
            <template x-for="acc in accounts" :key="acc.id">
                <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                    <x-fin.account-card account="acc" :balance="'acc.type === \'crypto\' ? cryptoVal : acc.balance'" />
                    <div class="mt-3 flex gap-2">
                        <button type="button" @click="openModal(acc, 'deposit')"
                            class="flex h-9 flex-1 items-center justify-center gap-1.5 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="plus" :size="15" /> <span x-text="$t('accounts.deposit')"></span>
                        </button>
                        <button type="button" @click="openModal(acc, 'withdraw')" :disabled="acc.type === 'crypto'"
                            class="flex h-9 flex-1 items-center justify-center gap-1.5 rounded-lg border border-themed text-sm font-medium text-body transition hover:bg-gray-50 disabled:opacity-40 dark:hover:bg-gray-800">
                            <x-icon name="minus" :size="15" /> <span x-text="$t('accounts.withdraw')"></span>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        {{-- Deposit / withdraw modal --}}
        <div x-show="selected" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4" @keydown.escape.window="close()">
            <div class="absolute inset-0 bg-gray-900/50" @click="close()"></div>
            <div x-show="selected" x-transition class="surface-card relative w-full max-w-md rounded-2xl border p-6 shadow-theme-xl">
                <div class="mb-4 flex items-start justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-heading" x-text="op === 'deposit' ? $t('accounts.depositTitle') : $t('accounts.withdrawTitle')"></h3>
                        <p class="text-sm text-muted" x-text="selected?.name"></p>
                    </div>
                    <button type="button" @click="close()" class="text-muted hover:text-heading"><x-icon name="x" :size="20" /></button>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('accounts.amount')"></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-muted">R$</span>
                            <input type="number" min="0" step="0.01" x-model="amount" placeholder="0,00"
                                class="focus-ring h-12 w-full rounded-lg border border-themed bg-transparent pl-10 pr-3 text-lg font-semibold tabular-nums text-heading" />
                        </div>
                        <p class="mt-1.5 text-xs text-muted" x-show="selected">
                            <span x-text="$t('accounts.currentBalance')"></span>: <span x-text="selected ? $currency(selected.balance, selected.currency === 'USD' ? 'USD' : 'BRL') : ''"></span>
                        </p>
                    </div>

                    <div x-show="accountTx.length > 0">
                        <p class="mb-2 text-xs font-medium uppercase text-muted" x-text="$t('accounts.statement')"></p>
                        <div class="max-h-52 space-y-1 overflow-y-auto">
                            <template x-for="tx in accountTx" :key="tx.id">
                                <x-fin.transaction-row tx="tx" />
                            </template>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" @click="close()" class="rounded-lg border border-themed px-4 py-2 text-sm text-body" x-text="$t('common.cancel')"></button>
                    <button type="button" @click="submit()" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.confirm')"></button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function accountsPage() {
                return {
                    selected: null, op: 'deposit', amount: '',
                    get accounts() { return this.$store.bank.accounts; },
                    get cryptoVal() { return finHelpers.portfolioValue(this.$store.invest.holdings); },
                    get accountTx() {
                        if (!this.selected) return [];
                        return finHelpers.sortByDateDesc(this.$store.bank.transactions.filter(t => t.accountId === this.selected.id)).slice(0, 8);
                    },
                    openModal(acc, op) { this.selected = acc; this.op = op; this.amount = ''; },
                    close() { this.selected = null; },
                    submit() {
                        if (!this.selected) return;
                        const value = Number(this.amount);
                        if (!(value > 0)) { this.$store.ui.notifyError(this.$t('accounts.invalidAmount')); return; }
                        if (this.op === 'deposit') {
                            this.$store.bank.deposit(this.selected.id, value, this.$t('accounts.depositDesc'));
                            this.$store.ui.notifySuccess(this.$t('accounts.deposited'));
                        } else {
                            const ok = this.$store.bank.withdraw(this.selected.id, value, this.$t('accounts.withdrawDesc'));
                            if (!ok) { this.$store.ui.notifyError(this.$t('accounts.insufficient')); return; }
                            this.$store.ui.notifySuccess(this.$t('accounts.withdrawn'));
                        }
                        this.close();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
