<x-layouts.guest title="Yeni parola">
    <h1 class="font-display text-[34px] leading-tight font-semibold">Yeni bir parola belirle.</h1>
    <form method="POST" action="{{ route('password.update') }}" class="mt-8 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-ui.field label="E-posta" name="email">
            <x-ui.input name="email" type="email" :value="$request->email" autocomplete="email" required />
        </x-ui.field>
        <x-ui.field label="Yeni parola" name="password">
            <x-ui.input name="password" type="password" autocomplete="new-password" required />
        </x-ui.field>
        <x-ui.field label="Yeni parola (tekrar)" name="password_confirmation">
            <x-ui.input name="password_confirmation" type="password" autocomplete="new-password" required />
        </x-ui.field>
        <x-ui.button class="w-full" size="lg">Parolayı kaydet</x-ui.button>
    </form>
</x-layouts.guest>
