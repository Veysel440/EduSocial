<x-layouts.guest title="Parolanı onayla">
    <p class="eyebrow">Güvenlik kontrolü</p>
    <h1 class="font-display mt-2 text-[34px] leading-tight font-semibold">Önce parolanı onayla.</h1>
    <p class="mt-2 text-muted">Hesap güvenliği ayarlarına girmeden önce bunun sen olduğunu doğrulamamız gerekiyor. Birkaç saat boyunca tekrar sorulmaz.</p>

    <form method="POST" action="{{ route('password.confirm.store') }}" class="mt-8 space-y-5">@csrf
        <x-ui.field label="Parola" name="password">
            <x-ui.input name="password" type="password" autocomplete="current-password" required autofocus />
        </x-ui.field>
        <x-ui.button class="w-full" size="lg">Onayla</x-ui.button>
    </form>
    <p class="mt-5 text-[14px]"><a href="{{ route('feed') }}" class="font-semibold text-muted hover:text-ink">Vazgeç, akışa dön</a></p>
</x-layouts.guest>
