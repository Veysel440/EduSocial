<x-layouts.guest title="Giriş">
    <p class="eyebrow">Tekrar hoş geldin</p>
    <h1 class="font-display mt-2 text-[34px] leading-tight font-semibold">Defterini aç.</h1>
    <p class="mt-2 text-muted">Hesabın yok mu? <a href="{{ route('register') }}" class="font-semibold text-ink underline decoration-highlight decoration-[3px] underline-offset-4">Kayıt ol</a></p>

    @if (session('status'))<p class="mt-6 rounded-[var(--radius-control)] bg-brand-soft px-4 py-3 text-[14px]" role="status">{{ session('status') }}</p>@endif

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf
        <x-ui.field label="E-posta" name="email">
            <x-ui.input name="email" type="email" autocomplete="email" required autofocus />
        </x-ui.field>
        <x-ui.field label="Parola" name="password">
            <x-ui.input name="password" type="password" autocomplete="current-password" required />
        </x-ui.field>
        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-[14px] text-muted">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-line-strong accent-[var(--color-brand)]"> Beni hatırla
            </label>
            <a href="{{ route('password.request') }}" class="text-[14px] font-semibold text-muted hover:text-ink">Parolamı unuttum</a>
        </div>
        <x-ui.button class="w-full" size="lg">Giriş yap</x-ui.button>
    </form>
</x-layouts.guest>
