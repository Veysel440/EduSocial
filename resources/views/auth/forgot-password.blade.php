<x-layouts.guest title="Parola sıfırlama">
    <p class="eyebrow">Parola</p>
    <h1 class="font-display mt-2 text-[34px] leading-tight font-semibold">Unuttun mu? Olur.</h1>
    <p class="mt-2 text-muted">E-posta adresini yaz, sıfırlama bağlantısı gönderelim.</p>
    @if (session('status'))<p class="mt-6 rounded-[var(--radius-control)] bg-brand-soft px-4 py-3 text-[14px]" role="status">{{ session('status') }}</p>@endif
    <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-5">
        @csrf
        <x-ui.field label="E-posta" name="email">
            <x-ui.input name="email" type="email" autocomplete="email" required autofocus />
        </x-ui.field>
        <x-ui.button class="w-full" size="lg">Bağlantıyı gönder</x-ui.button>
        <a href="{{ route('login') }}" class="flex items-center justify-center gap-1.5 text-[14px] font-semibold text-muted hover:text-ink"><x-ui.icon name="arrow-left" :size="16" /> Girişe dön</a>
    </form>
</x-layouts.guest>
