<x-layouts.guest title="Kayıt ol">
    <p class="eyebrow">Yeni defter</p>
    <h1 class="font-display mt-2 text-[34px] leading-tight font-semibold">Aramıza katıl.</h1>
    <p class="mt-2 text-muted">Zaten üye misin? <a href="{{ route('login') }}" class="font-semibold text-ink underline decoration-highlight decoration-[3px] underline-offset-4">Giriş yap</a></p>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
        @csrf
        <x-ui.field label="Ad soyad" name="name">
            <x-ui.input name="name" autocomplete="name" required autofocus />
        </x-ui.field>
        <x-ui.field label="E-posta" name="email">
            <x-ui.input name="email" type="email" autocomplete="email" required />
        </x-ui.field>

        <fieldset>
            <legend class="mb-2 text-[13.5px] font-semibold">Platformda kimsin?</legend>
            <div class="grid grid-cols-2 gap-2">
                @foreach ($roles as $role)
                    <label class="cursor-pointer">
                        <input type="radio" name="audience_role" value="{{ $role->value }}" class="peer sr-only" @checked(old('audience_role', 'student') === $role->value) required>
                        <span class="flex h-12 items-center justify-center rounded-[var(--radius-control)] border border-line-strong bg-surface text-[14.5px] font-semibold text-muted transition peer-checked:border-brand peer-checked:bg-brand-soft peer-checked:text-ink peer-focus-visible:ring-[3px] peer-focus-visible:ring-focus/40 dark:peer-checked:border-highlight">{{ $role->label() }}</span>
                    </label>
                @endforeach
            </div>
            <p class="mt-2 text-[13px] text-muted">Eğitimci hesapları bir yönetici doğruladıktan sonra duyuru paylaşabilir.</p>
            @error('audience_role')<p class="mt-1 text-[13px] font-medium text-danger" role="alert">{{ $message }}</p>@enderror
        </fieldset>

        <x-ui.field label="Parola" name="password" hint="En az 8 karakter.">
            <x-ui.input name="password" type="password" autocomplete="new-password" required />
        </x-ui.field>
        <x-ui.field label="Parola (tekrar)" name="password_confirmation">
            <x-ui.input name="password_confirmation" type="password" autocomplete="new-password" required />
        </x-ui.field>
        <x-ui.button class="w-full" size="lg">Hesabımı oluştur</x-ui.button>
    </form>
</x-layouts.guest>
