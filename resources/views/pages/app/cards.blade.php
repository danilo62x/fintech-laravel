<x-layout.app>
    <div x-data="cardsPage()">
        <x-app.page-header title="cards.title" subtitle="cards.subtitle"
            :crumbs="[['key' => 'appNav.dashboard', 'href' => route('dashboard')], ['key' => 'cards.title']]">
            <x-slot:action>
                <button type="button" @click="createOpen = true"
                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" /> <span x-text="$t('cards.createVirtual')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="grid gap-6 lg:grid-cols-[340px_1fr]">
            {{-- Card list --}}
            <div class="space-y-3">
                <template x-for="card in cards" :key="card.id">
                    <button type="button" @click="activeId = card.id"
                        class="block w-full rounded-2xl transition"
                        :class="card.id === activeId ? 'ring-2 ring-brand-500' : 'opacity-90 hover:opacity-100'">
                        <x-fin.credit-card-visual card="card" />
                    </button>
                </template>
            </div>

            {{-- Active card detail --}}
            <div class="space-y-6" x-show="active">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                        <p class="text-sm text-muted" x-text="$t('cards.invoice')"></p>
                        <p class="mt-1 text-xl font-bold tabular-nums text-heading" x-text="active ? $currency(active.invoice, 'BRL') : ''"></p>
                    </div>
                    <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                        <p class="text-sm text-muted" x-text="$t('cards.limit')"></p>
                        <p class="mt-1 text-xl font-bold tabular-nums text-heading" x-text="active ? $currency(active.limit, 'BRL') : ''"></p>
                    </div>
                    <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                        <p class="text-sm text-muted" x-text="$t('cards.available')"></p>
                        <p class="mt-1 text-xl font-bold tabular-nums text-heading" x-text="active ? $currency(active.limit - active.invoice, 'BRL') : ''"></p>
                    </div>
                </div>

                <div class="surface-card flex items-center justify-between rounded-2xl border p-5 shadow-theme-sm">
                    <div>
                        <p class="text-sm font-medium text-heading" x-text="$t('cards.status')"></p>
                        <p class="text-xs text-muted" x-text="active && active.status === 'active' ? $t('cards.statusActive') : $t('cards.statusLocked')"></p>
                    </div>
                    <button type="button" @click="toggle()"
                        class="inline-flex h-10 items-center gap-2 rounded-lg px-4 text-sm font-medium transition"
                        :class="active && active.status === 'active' ? 'border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800' : 'bg-success-500 text-white hover:bg-success-600'">
                        <template x-if="active && active.status === 'active'"><x-icon name="lock" :size="16" /></template>
                        <template x-if="active && active.status !== 'active'"><x-icon name="check" :size="16" /></template>
                        <span x-text="active && active.status === 'active' ? $t('cards.lock') : $t('cards.unlock')"></span>
                    </button>
                </div>

                <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                    <h3 class="text-sm font-semibold text-heading" x-text="$t('cards.transactions')"></h3>
                    <div class="mt-3 space-y-1">
                        <template x-if="cardTx.length === 0">
                            <p class="py-8 text-center text-sm text-muted" x-text="$t('common.noResults')"></p>
                        </template>
                        <template x-for="tx in cardTx" :key="tx.id">
                            <x-fin.transaction-row tx="tx" />
                        </template>
                    </div>
                </div>
            </div>
        </div>

        {{-- Create virtual card modal --}}
        <div x-show="createOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4" @keydown.escape.window="createOpen = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="createOpen = false"></div>
            <div x-show="createOpen" x-transition class="surface-card relative w-full max-w-md rounded-2xl border p-6 shadow-theme-xl">
                <div class="mb-4 flex items-start justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-heading" x-text="$t('cards.createVirtual')"></h3>
                        <p class="text-sm text-muted" x-text="$t('cards.createSubtitle')"></p>
                    </div>
                    <button type="button" @click="createOpen = false" class="text-muted hover:text-heading"><x-icon name="x" :size="20" /></button>
                </div>
                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('cards.linkedAccount')"></label>
                <select x-model="accountId" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                    <template x-for="a in accounts.filter(x => x.type !== 'crypto')" :key="a.id">
                        <option :value="a.id" x-text="a.name"></option>
                    </template>
                </select>
                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" @click="createOpen = false" class="rounded-lg border border-themed px-4 py-2 text-sm text-body" x-text="$t('common.cancel')"></button>
                    <button type="button" @click="create()" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.confirm')"></button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function cardsPage() {
                return {
                    activeId: (window.FIN.cards[0] || {}).id || '',
                    createOpen: false,
                    accountId: (window.FIN.accounts[0] || {}).id || '',
                    get cards() { return this.$store.bank.cards; },
                    get accounts() { return this.$store.bank.accounts; },
                    get active() { return this.cards.find(c => c.id === this.activeId) || this.cards[0]; },
                    get cardTx() {
                        if (!this.active) return [];
                        return finHelpers.sortByDateDesc(this.$store.bank.transactions.filter(t => t.method === 'card' && t.accountId === this.active.accountId)).slice(0, 8);
                    },
                    toggle() {
                        if (!this.active) return;
                        const wasActive = this.active.status === 'active';
                        this.$store.bank.toggleCardLock(this.active.id);
                        this.$store.ui.notifySuccess(wasActive ? this.$t('cards.lockedToast') : this.$t('cards.unlockedToast'));
                    },
                    create() {
                        const card = this.$store.bank.createVirtualCard(this.accountId);
                        this.activeId = card.id;
                        this.createOpen = false;
                        this.$store.ui.notifySuccess(this.$t('cards.created'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
