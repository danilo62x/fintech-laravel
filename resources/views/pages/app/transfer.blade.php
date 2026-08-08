<x-layout.app>
    <x-app.page-header title="transfer.title" subtitle="transfer.subtitle"
        :crumbs="[['key' => 'appNav.dashboard', 'href' => route('dashboard')], ['key' => 'transfer.title']]" />

    <div x-data="transferWizard()">
        {{-- Receipt view --}}
        <template x-if="receipt">
            <div class="surface-card mx-auto max-w-lg rounded-2xl border p-8 text-center shadow-theme-sm">
                <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-success-50 text-success-600 dark:bg-success-500/15"><x-icon name="check-circle" :size="32" /></span>
                <h3 class="mt-5 text-xl font-bold text-heading" x-text="$t('transfer.receipt.title')"></h3>
                <p class="mt-1 text-sm text-muted" x-text="$t('transfer.receipt.subtitle')"></p>
                <dl class="mt-6 space-y-3 rounded-xl border border-dashed border-themed p-5 text-left text-sm">
                    <div class="flex items-center justify-between gap-4"><dt class="text-muted" x-text="$t('transfer.receipt.amount')"></dt><dd class="text-right text-base font-bold text-heading" x-text="$currency(Math.abs(receipt.amount), 'BRL')"></dd></div>
                    <div class="flex items-center justify-between gap-4"><dt class="text-muted" x-text="$t('transfer.receipt.to')"></dt><dd class="text-right font-medium text-body" x-text="receipt.counterparty"></dd></div>
                    <div class="flex items-center justify-between gap-4"><dt class="text-muted" x-text="$t('transfer.receipt.method')"></dt><dd class="text-right font-medium text-body" x-text="$t('tx.methods.' + receipt.method)"></dd></div>
                    <div class="flex items-center justify-between gap-4"><dt class="text-muted" x-text="$t('transfer.receipt.date')"></dt><dd class="text-right font-medium text-body" x-text="$datetime(receipt.date)"></dd></div>
                    <div class="flex items-center justify-between gap-4"><dt class="text-muted" x-text="$t('transfer.receipt.id')"></dt><dd class="text-right font-medium text-body" x-text="receipt.id"></dd></div>
                </dl>
                <button type="button" @click="newTransfer()" class="mt-6 inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" /> <span x-text="$t('transfer.receipt.new')"></span>
                </button>
            </div>
        </template>

        {{-- Wizard --}}
        <template x-if="!receipt">
            <div class="surface-card mx-auto max-w-2xl rounded-2xl border p-6 shadow-theme-sm md:p-8">
                {{-- Step indicator --}}
                <div class="flex items-center">
                    <template x-for="(label, i) in steps" :key="i">
                        <div class="flex flex-1 items-center" :class="i < steps.length - 1 ? '' : 'flex-none'">
                            <div class="flex flex-col items-center gap-1.5">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full text-xs font-semibold transition"
                                    :class="i < draft.step ? 'bg-brand-500 text-white' : (i === draft.step ? 'bg-brand-500 text-white ring-4 ring-brand-500/20' : 'bg-gray-100 text-muted dark:bg-gray-800')"
                                    x-text="i + 1"></span>
                                <span class="text-[11px] font-medium" :class="i <= draft.step ? 'text-heading' : 'text-muted'" x-text="label"></span>
                            </div>
                            <div x-show="i < steps.length - 1" class="mx-2 h-0.5 flex-1 rounded" :class="i < draft.step ? 'bg-brand-500' : 'bg-gray-200 dark:bg-gray-700'"></div>
                        </div>
                    </template>
                </div>

                <div class="mt-8 min-h-[260px]">
                    {{-- Step 0 — type --}}
                    <div x-show="draft.step === 0">
                        <h3 class="mb-4 text-base font-semibold text-heading" x-text="$t('transfer.steps.type')"></h3>
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                            <template x-for="tp in types" :key="tp.id">
                                <button type="button" @click="setType(tp.id)"
                                    class="flex flex-col items-center gap-2 rounded-xl border p-4 transition"
                                    :class="draft.type === tp.id ? 'border-brand-500 bg-brand-50 dark:bg-brand-500/10' : 'border-themed hover:border-brand-300'">
                                    <span class="flex h-11 w-11 items-center justify-center rounded-full"
                                        :class="draft.type === tp.id ? 'bg-brand-500 text-white' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300'"
                                        x-html="finTransferIcon(tp.icon)"></span>
                                    <span class="text-sm font-medium" :class="draft.type === tp.id ? 'text-brand-600 dark:text-brand-400' : 'text-body'" x-text="$t('transfer.types.' + tp.id)"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    {{-- Step 1 — destination --}}
                    <div x-show="draft.step === 1">
                        <h3 class="mb-4 text-base font-semibold text-heading" x-text="$t('transfer.steps.destination')"></h3>
                        <div class="space-y-2">
                            <template x-for="b in filteredBeneficiaries" :key="b.id">
                                <button type="button" @click="$store.bank.setDraft({ beneficiaryId: b.id, manualKey: '' })"
                                    class="flex w-full items-center gap-3 rounded-xl border p-3 text-left transition"
                                    :class="draft.beneficiaryId === b.id ? 'border-brand-500 bg-brand-50 dark:bg-brand-500/10' : 'border-themed hover:border-brand-300'">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-50 text-brand-600 dark:bg-brand-500/15"
                                        x-html="finTransferIcon(b.kind === 'crypto' ? 'bitcoin' : (b.kind === 'pix' ? 'pix' : 'bank'))"></span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-heading" x-text="b.name"></p>
                                        <p class="truncate text-xs text-muted" x-text="b.bank + ' · ' + b.key"></p>
                                    </div>
                                    <template x-if="draft.beneficiaryId === b.id"><span class="text-brand-500"><x-icon name="check" :size="18" /></span></template>
                                </button>
                            </template>
                        </div>
                        <div class="mt-4">
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('transfer.destination.manual')"></label>
                            <input :value="draft.manualKey" @input="$store.bank.setDraft({ manualKey: $event.target.value, beneficiaryId: null })"
                                :placeholder="draft.type === 'crypto' ? $t('transfer.destination.walletPlaceholder') : $t('transfer.destination.keyPlaceholder')"
                                class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                        </div>
                    </div>

                    {{-- Step 2 — amount --}}
                    <div x-show="draft.step === 2">
                        <h3 class="mb-4 text-base font-semibold text-heading" x-text="$t('transfer.steps.amount')"></h3>
                        <div class="space-y-4">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('transfer.amount.from')"></label>
                                <select :value="draft.fromAccountId" @change="$store.bank.setDraft({ fromAccountId: $event.target.value })"
                                    class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                                    <template x-for="a in accounts.filter(x => x.type !== 'crypto')" :key="a.id">
                                        <option :value="a.id" x-text="a.name + ' — ' + $currency(a.balance, a.currency === 'USD' ? 'USD' : 'BRL')"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('transfer.amount.value')"></label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-muted">R$</span>
                                    <input type="number" min="0" step="0.01" :value="draft.amount || ''" @input="$store.bank.setDraft({ amount: Number($event.target.value) })" placeholder="0,00"
                                        class="focus-ring h-12 w-full rounded-lg border border-themed bg-transparent pl-10 pr-3 text-lg font-semibold tabular-nums text-heading" />
                                </div>
                                <p x-show="fromAccount && draft.amount > fromAccount.balance" x-cloak class="mt-1 text-xs text-error-500" x-text="$t('transfer.amount.insufficient')"></p>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('transfer.amount.description')"></label>
                                <input :value="draft.description" @input="$store.bank.setDraft({ description: $event.target.value })" :placeholder="$t('transfer.amount.descriptionPlaceholder')"
                                    class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                            </div>
                        </div>
                    </div>

                    {{-- Step 3 — review --}}
                    <div x-show="draft.step === 3">
                        <h3 class="mb-4 text-base font-semibold text-heading" x-text="$t('transfer.steps.review')"></h3>
                        <dl class="space-y-3 rounded-xl border border-themed p-5 text-sm">
                            <div class="flex items-center justify-between gap-4"><dt class="text-muted" x-text="$t('transfer.review.type')"></dt><dd class="text-right font-medium text-body" x-text="draft.type ? $t('transfer.types.' + draft.type) : '—'"></dd></div>
                            <div class="flex items-center justify-between gap-4"><dt class="text-muted" x-text="$t('transfer.review.to')"></dt><dd class="text-right font-medium text-body" x-text="(beneficiary && beneficiary.name) || draft.manualKey || '—'"></dd></div>
                            <div class="flex items-center justify-between gap-4"><dt class="text-muted" x-text="$t('transfer.review.from')"></dt><dd class="text-right font-medium text-body" x-text="(fromAccount && fromAccount.name) || '—'"></dd></div>
                            <div class="flex items-center justify-between gap-4"><dt class="text-muted" x-text="$t('transfer.review.amount')"></dt><dd class="text-right text-base font-bold text-heading" x-text="$currency(draft.amount, 'BRL')"></dd></div>
                            <div class="flex items-center justify-between gap-4" x-show="draft.description"><dt class="text-muted" x-text="$t('transfer.review.description')"></dt><dd class="text-right font-medium text-body" x-text="draft.description"></dd></div>
                        </dl>
                        <div class="mt-4">
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('transfer.review.password')"></label>
                            <input type="password" x-model="password" placeholder="••••••" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                            <p class="mt-1 text-xs text-muted" x-text="$t('transfer.review.passwordHint')"></p>
                        </div>
                    </div>
                </div>

                {{-- nav --}}
                <div class="mt-6 flex items-center justify-between border-t border-themed pt-5">
                    <button type="button" @click="back()" :disabled="draft.step === 0"
                        class="flex h-11 items-center gap-1.5 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 disabled:opacity-40 dark:hover:bg-gray-800">
                        <x-icon name="chevron-left" :size="16" /> <span x-text="$t('common.back')"></span>
                    </button>
                    <button x-show="draft.step < 3" type="button" @click="next()" :disabled="!canNext()"
                        class="flex h-11 items-center gap-1.5 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-40">
                        <span x-text="$t('common.next')"></span> <x-icon name="chevron-right" :size="16" />
                    </button>
                    <button x-show="draft.step === 3" type="button" @click="confirm()"
                        class="flex h-11 items-center gap-1.5 rounded-lg bg-success-500 px-5 text-sm font-medium text-white transition hover:bg-success-600">
                        <x-icon name="check" :size="16" /> <span x-text="$t('transfer.review.confirm')"></span>
                    </button>
                </div>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            window.finTransferIcon = (name) => finIcon(name, 20);
            function transferWizard() {
                return {
                    password: '',
                    types: [
                        { id: 'pix', icon: 'pix' },
                        { id: 'ted', icon: 'bank' },
                        { id: 'boleto', icon: 'file-invoice' },
                        { id: 'crypto', icon: 'bitcoin' },
                    ],
                    get draft() { return this.$store.bank.draft; },
                    get accounts() { return this.$store.bank.accounts; },
                    get beneficiaries() { return this.$store.bank.beneficiaries; },
                    get steps() { return [this.$t('transfer.steps.type'), this.$t('transfer.steps.destination'), this.$t('transfer.steps.amount'), this.$t('transfer.steps.review')]; },
                    get fromAccount() { return this.accounts.find(a => a.id === this.draft.fromAccountId); },
                    get beneficiary() { return this.beneficiaries.find(b => b.id === this.draft.beneficiaryId); },
                    get receipt() { return this.$store.bank.transactions.find(t => t.id === this.$store.bank.lastReceiptId); },
                    get filteredBeneficiaries() {
                        return this.beneficiaries.filter(b => this.draft.type === 'crypto' ? b.kind === 'crypto' : b.kind !== 'crypto');
                    },
                    setType(id) { this.$store.bank.setDraft({ type: id, beneficiaryId: null, manualKey: '', asset: id === 'crypto' ? 'BTC' : null }); },
                    canNext() {
                        const d = this.draft;
                        if (d.step === 0) return d.type !== null;
                        if (d.step === 1) return Boolean(d.beneficiaryId || (d.manualKey || '').trim());
                        if (d.step === 2) return d.amount > 0 && !!this.fromAccount && d.amount <= this.fromAccount.balance;
                        return true;
                    },
                    next() { this.$store.bank.setDraft({ step: Math.min(this.draft.step + 1, 3) }); },
                    back() { this.$store.bank.setDraft({ step: Math.max(this.draft.step - 1, 0) }); },
                    confirm() {
                        if (!this.password) { this.$store.ui.notifyError(this.$t('transfer.review.passwordRequired')); return; }
                        const tx = this.$store.bank.confirmTransfer();
                        if (tx) { this.password = ''; this.$store.ui.notifySuccess(this.$t('transfer.review.success')); }
                        else { this.$store.ui.notifyError(this.$t('transfer.review.failed')); }
                    },
                    newTransfer() { this.$store.bank.resetDraft(); },
                };
            }
        </script>
    @endpush
</x-layout.app>
