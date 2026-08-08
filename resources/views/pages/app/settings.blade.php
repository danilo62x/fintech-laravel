<x-layout.app>
    <x-app.page-header title="settings.title" subtitle="settings.subtitle"
        :crumbs="[['key' => 'appNav.dashboard', 'href' => route('dashboard')], ['key' => 'settings.title']]" />

    <div class="surface-card rounded-2xl border p-5 shadow-theme-sm md:p-6" x-data="settingsPage()">
        {{-- Tabs --}}
        <div class="flex flex-wrap gap-1 border-b border-themed">
            @php($tabs = [
                ['i' => 0, 'icon' => 'user', 'key' => 'profile'],
                ['i' => 1, 'icon' => 'shield', 'key' => 'security'],
                ['i' => 2, 'icon' => 'bell', 'key' => 'notifications'],
                ['i' => 3, 'icon' => 'sliders', 'key' => 'limits'],
            ])
            @foreach ($tabs as $tb)
                <button type="button" @click="tab = {{ $tb['i'] }}" class="flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition"
                    :class="tab === {{ $tb['i'] }} ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-body'">
                    <x-icon name="{{ $tb['icon'] }}" :size="16" /> <span x-text="$t('settings.tabs.{{ $tb['key'] }}')"></span>
                </button>
            @endforeach
        </div>

        <div class="pt-6">
            {{-- Profile --}}
            <form x-show="tab === 0" class="max-w-lg space-y-4" @submit.prevent="saveProfile()">
                <div class="flex items-center gap-4">
                    <span class="flex h-16 w-16 items-center justify-center rounded-full bg-brand-500 text-xl font-bold text-white" x-text="initials"></span>
                    <button type="button" class="rounded-lg border border-themed px-4 py-2 text-sm text-body" x-text="$t('settings.profile.changePhoto')"></button>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.name')"></label>
                    <input x-model="name" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.email')"></label>
                    <input type="email" x-model="email" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.document')"></label>
                    <input :value="$store.auth.user?.document || ''" disabled class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body opacity-60" />
                </div>
                <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('settings.profile.save')"></button>
            </form>

            {{-- Security --}}
            <div x-show="tab === 1" class="max-w-lg space-y-6">
                <div class="surface-card flex items-center justify-between rounded-xl border p-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="shield-check" :size="20" /></span>
                        <div>
                            <p class="text-sm font-medium text-heading" x-text="$t('settings.security.twoFA')"></p>
                            <p class="text-xs text-muted" x-text="$t('settings.security.twoFADesc')"></p>
                        </div>
                    </div>
                    <button type="button" @click="twoFA = !twoFA; $store.ui.notifySuccess($t('settings.saved'))" role="switch" :aria-checked="twoFA"
                        class="relative inline-flex h-6 w-11 items-center rounded-full transition" :class="twoFA ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-600'">
                        <span class="inline-block h-5 w-5 transform rounded-full bg-white transition" :class="twoFA ? 'translate-x-5' : 'translate-x-0.5'"></span>
                    </button>
                </div>
                <form class="space-y-4" @submit.prevent="$store.ui.notifySuccess($t('settings.security.passwordUpdated'))">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.security.current')"></label>
                        <input type="password" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.security.new')"></label>
                        <input type="password" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                    </div>
                    <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('settings.security.update')"></button>
                </form>
            </div>

            {{-- Notifications --}}
            <div x-show="tab === 2" class="max-w-lg space-y-3">
                <template x-for="k in ['email','push','transactions','marketing']" :key="k">
                    <div class="surface-card flex items-center justify-between rounded-xl border p-4">
                        <div>
                            <p class="text-sm font-medium text-heading" x-text="$t('settings.notifications.' + k)"></p>
                            <p class="text-xs text-muted" x-text="$t('settings.notifications.' + k + 'Desc')"></p>
                        </div>
                        <button type="button" @click="notif[k] = !notif[k]; $store.ui.notifySuccess($t('settings.saved'))" role="switch" :aria-checked="notif[k]"
                            class="relative inline-flex h-6 w-11 items-center rounded-full transition" :class="notif[k] ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-600'">
                            <span class="inline-block h-5 w-5 transform rounded-full bg-white transition" :class="notif[k] ? 'translate-x-5' : 'translate-x-0.5'"></span>
                        </button>
                    </div>
                </template>
            </div>

            {{-- Limits --}}
            <div x-show="tab === 3" class="max-w-lg space-y-5">
                <template x-for="k in ['pixDay','cardDay','withdrawDay']" :key="k">
                    <div>
                        <div class="mb-1.5 flex items-center justify-between">
                            <label class="text-sm font-medium text-heading" x-text="$t('settings.limits.' + k)"></label>
                            <span class="text-sm font-semibold tabular-nums text-brand-600" x-text="'R$ ' + limits[k].toLocaleString('pt-BR')"></span>
                        </div>
                        <input type="range" min="0" max="10000" step="500" x-model.number="limits[k]" class="w-full accent-brand-500" />
                    </div>
                </template>
                <button type="button" @click="$store.ui.notifySuccess($t('settings.saved'))" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function settingsPage() {
                return {
                    tab: 0,
                    name: (window.FIN.user && window.FIN.user.name) || '',
                    email: (window.FIN.user && window.FIN.user.email) || '',
                    twoFA: true,
                    notif: { email: true, push: true, transactions: true, marketing: false },
                    limits: { pixDay: 5000, cardDay: 3000, withdrawDay: 2000 },
                    init() {
                        const u = this.$store.auth.user;
                        if (u) { this.name = u.name || this.name; this.email = u.email || this.email; }
                    },
                    get initials() {
                        return (this.name || '').split(' ').slice(0, 2).map(w => (w[0] || '').toUpperCase()).join('');
                    },
                    saveProfile() {
                        this.$store.auth.updateProfile({ name: this.name, email: this.email });
                        this.$store.ui.notifySuccess(this.$t('settings.profile.saved'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
