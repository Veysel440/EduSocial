<x-layouts.guest title="İki adımlı doğrulama">
    <div x-data="{ recovery: {{ $errors->has('recovery_code') ? 'true' : 'false' }} }">
        <p class="eyebrow">İki adımlı doğrulama</p>
        <h1 class="font-display mt-2 text-[34px] leading-tight font-semibold" x-text="recovery ? 'Kurtarma koduyla gir.' : 'Kodu gir.'">Kodu gir.</h1>
        <p class="mt-2 text-muted" x-show="! recovery">Doğrulama uygulamandaki 6 haneli kodu yaz.</p>
        <p class="mt-2 text-muted" x-show="recovery" x-cloak>Kurulumda kaydettiğin kurtarma kodlarından birini yaz. Her kod bir kez çalışır.</p>

        <form method="POST" action="{{ route('two-factor.login.store') }}" class="mt-8 space-y-5">@csrf
            <div x-show="! recovery">
                <x-ui.field label="Doğrulama kodu" name="code">
                    <x-ui.input name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="7" autofocus x-bind:disabled="recovery" class="font-mono text-[20px] tracking-[0.35em]" />
                </x-ui.field>
            </div>
            <div x-show="recovery" x-cloak>
                <x-ui.field label="Kurtarma kodu" name="recovery_code">
                    <x-ui.input name="recovery_code" autocomplete="off" spellcheck="false" x-bind:disabled="! recovery" class="font-mono tracking-wider" />
                </x-ui.field>
            </div>
            <x-ui.button class="w-full" size="lg">Giriş yap</x-ui.button>
        </form>

        <button type="button" class="mt-5 text-[14px] font-semibold text-muted underline hover:text-ink" x-on:click="recovery = ! recovery; $nextTick(() => $root.querySelector(recovery ? '[name=recovery_code]' : '[name=code]').focus())">
            <span x-text="recovery ? 'Doğrulama koduyla gir' : 'Telefonum yanımda değil'">Telefonum yanımda değil</span>
        </button>
    </div>
</x-layouts.guest>
