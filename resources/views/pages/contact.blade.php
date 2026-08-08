@php($info = [
    ['icon' => 'mail', 'labelKey' => 'contact.info.email', 'value' => 'suporte@nimbusbank.com'],
    ['icon' => 'phone', 'labelKey' => 'contact.info.phone', 'value' => '+55 11 4000-9000'],
    ['icon' => 'map-pin', 'labelKey' => 'contact.info.address', 'valueKey' => 'contact.info.addressValue'],
])
<x-layout.public>
    <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8" x-data>
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('contact.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('contact.subtitle')"></p>
        </div>

        <div class="mt-12 grid gap-8 lg:grid-cols-[1fr_1.4fr]">
            <div class="space-y-4">
                @foreach ($info as $i)
                    <div class="surface-card flex items-start gap-4 rounded-2xl border p-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="{{ $i['icon'] }}" :size="20" />
                        </span>
                        <div>
                            <p class="text-sm font-medium text-heading" x-text="$t('{{ $i['labelKey'] }}')"></p>
                            <p class="mt-0.5 text-sm text-muted">
                                @isset($i['valueKey'])<span x-text="$t('{{ $i['valueKey'] }}')"></span>@else{{ $i['value'] }}@endisset
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="surface-card rounded-2xl border p-6 md:p-8">
                <form class="space-y-5"
                    x-data="{
                        form: { name: '', email: '', subject: '', message: '' },
                        errors: {}, submitting: false,
                        submit() {
                            const err = {};
                            if (!this.form.name.trim()) err.name = $t('contact.form.errors.name');
                            if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(this.form.email)) err.email = $t('contact.form.errors.email');
                            if (!this.form.subject.trim()) err.subject = $t('contact.form.errors.subject');
                            if (this.form.message.trim().length < 10) err.message = $t('contact.form.errors.message');
                            this.errors = err;
                            if (Object.keys(err).length) return;
                            this.submitting = true;
                            setTimeout(() => {
                                $store.ui.notifySuccess($t('contact.form.success'));
                                this.form = { name: '', email: '', subject: '', message: '' };
                                this.submitting = false;
                            }, 500);
                        }
                    }"
                    @submit.prevent="submit()">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('contact.form.name')"></label>
                            <input x-model="form.name" placeholder="Maria Silva" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="errors.name ? 'border-error-500' : 'border-themed'" />
                            <p x-show="errors.name" x-cloak class="text-xs text-error-500" x-text="errors.name"></p>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('contact.form.email')"></label>
                            <input type="email" x-model="form.email" placeholder="seu@email.com" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="errors.email ? 'border-error-500' : 'border-themed'" />
                            <p x-show="errors.email" x-cloak class="text-xs text-error-500" x-text="errors.email"></p>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('contact.form.subject')"></label>
                        <input x-model="form.subject" :placeholder="$t('contact.form.subject')" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="errors.subject ? 'border-error-500' : 'border-themed'" />
                        <p x-show="errors.subject" x-cloak class="text-xs text-error-500" x-text="errors.subject"></p>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('contact.form.message')"></label>
                        <textarea x-model="form.message" rows="5" :placeholder="$t('contact.form.message')" class="focus-ring w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm text-body" :class="errors.message ? 'border-error-500' : 'border-themed'"></textarea>
                        <p x-show="errors.message" x-cloak class="text-xs text-error-500" x-text="errors.message"></p>
                    </div>
                    <button type="submit" :disabled="submitting"
                        class="flex h-11 w-full items-center justify-center rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600 focus-ring disabled:opacity-60"
                        x-text="submitting ? $t('contact.form.sending') : $t('contact.form.send')"></button>
                </form>
            </div>
        </div>
    </div>
</x-layout.public>
