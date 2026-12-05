<x-layouts.app title="Hesap güvenliği">
    <x-ui.page-header eyebrow="Hesap" title="Güvenlik">
        <x-slot:lead>Parolan, e-posta adresin ve iki adımlı doğrulama. Bu sayfa parolanı yeniden sorar; birkaç saat boyunca tekrar sormaz.</x-slot:lead>
    </x-ui.page-header>

    {{-- E-posta --}}
    <section aria-labelledby="eposta" class="flex flex-wrap items-center gap-3 rounded-[var(--radius-card)] border border-rule bg-surface px-6 py-5 shadow-page">
        <x-ui.icon name="mail" :size="20" class="text-muted" />
        <div class="min-w-0 flex-1">
            <h2 id="eposta" class="text-[13px] font-semibold text-muted">E-posta</h2>
            <p class="truncate font-semibold">{{ $user->email }}</p>
        </div>
        <x-ui.badge tone="brand" icon="check">Doğrulandı</x-ui.badge>
        <a href="{{ route('profile.edit') }}" class="text-[14px] font-semibold text-muted hover:text-ink">Değiştir</a>
    </section>

    {{-- İki adımlı doğrulama --}}
    <section aria-labelledby="iki-adim" class="margin-card mt-6 p-6 pl-8 {{ $user->two_factor_confirmed_at ? 'margin-note' : 'margin-question' }}">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 id="iki-adim" class="font-display text-[22px] font-semibold">İki adımlı doğrulama</h2>
                <p class="mt-1 max-w-prose text-[14.5px] text-muted">Girişte parolana ek olarak telefonundaki doğrulama uygulamasının (Google Authenticator, Microsoft Authenticator, 2FAS…) ürettiği 6 haneli kod istenir. Parolan ele geçse bile hesabına girilemez.</p>
            </div>
            @if ($user->two_factor_confirmed_at)
                <x-ui.badge tone="brand" icon="shield">Açık · {{ $user->two_factor_confirmed_at->translatedFormat('j F Y') }}</x-ui.badge>
            @elseif ($pendingSetup)
                <x-ui.badge tone="highlight">Kurulum sürüyor</x-ui.badge>
            @else
                <x-ui.badge tone="outline">Kapalı</x-ui.badge>
            @endif
        </div>

        @if ($user->isStaff())
            <p class="mt-4 flex items-start gap-2.5 rounded-[var(--radius-control)] bg-brand-soft px-4 py-3 text-[14px]">
                <x-ui.icon name="shield" :size="18" class="mt-0.5 shrink-0" />
                <span><strong>Personel hesabı:</strong> yönetim ekranları ve moderasyon yetkileri yalnız iki adımlı doğrulama açıkken çalışır.</span>
            </p>
        @endif

        @if ($pendingSetup)
            <div class="mt-6 grid gap-6 md:grid-cols-[auto_1fr]">
                {{-- QR her temada beyaz zeminde: tarayıcı uygulamalar koyu zeminde okumakta zorlanır --}}
                <div class="w-fit self-start rounded-[var(--radius-control)] bg-white p-3 ring-1 ring-rule [&_svg]:h-[168px] [&_svg]:w-[168px]">{!! $user->twoFactorQrCodeSvg() !!}</div>
                <div class="min-w-0">
                    <ol class="list-decimal space-y-1.5 pl-5 text-[14.5px]">
                        <li>Doğrulama uygulamasında “hesap ekle”ye dokun ve QR kodu tara.</li>
                        <li>Tarayamıyorsan bu anahtarı elle yaz: <code class="font-mono text-[13.5px] font-semibold tracking-wider break-all select-all">{{ trim(chunk_split(decrypt($user->two_factor_secret), 4, ' ')) }}</code></li>
                        <li>Uygulamanın gösterdiği 6 haneli kodu aşağıya gir.</li>
                    </ol>
                    <form method="POST" action="{{ route('two-factor.confirm') }}" class="mt-4 flex flex-wrap items-end gap-3">@csrf
                        <div class="space-y-1.5">
                            <label for="kurulum-kodu" class="block text-[13.5px] font-semibold">Doğrulama kodu</label>
                            <input id="kurulum-kodu" name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9 ]*" maxlength="7" required autofocus
                                @error('code', 'confirmTwoFactorAuthentication') aria-invalid="true" aria-describedby="kurulum-kodu-hata" @enderror
                                class="block h-11 w-40 rounded-[var(--radius-control)] border border-line-strong bg-surface px-3.5 font-mono text-[18px] tracking-[0.3em] focus:border-focus focus:ring-[3px] focus:ring-focus/25 focus:outline-none">
                        </div>
                        <x-ui.button icon="check">Onayla ve aç</x-ui.button>
                    </form>
                    @error('code', 'confirmTwoFactorAuthentication')
                        <p id="kurulum-kodu-hata" class="mt-2 flex items-center gap-1.5 text-[13.5px] font-medium text-danger" role="alert"><x-ui.icon name="x" :size="14" /> {{ $message }}</p>
                    @enderror
                    <form method="POST" action="{{ route('two-factor.disable') }}" class="mt-4">@csrf @method('DELETE')
                        <button class="text-[14px] font-semibold text-muted underline hover:text-ink">Kurulumu iptal et</button>
                    </form>
                </div>
            </div>
        @elseif ($user->two_factor_confirmed_at)
            @if ($showRecoveryCodes)
                <div class="mt-6 rounded-[var(--radius-card)] border-2 border-dashed border-highlight/60 bg-surface-sunk px-5 py-5" x-data="{ copied: false }">
                    <p class="eyebrow">Kurtarma kodların · yalnız şimdi görünür</p>
                    <p class="mt-1 text-[14px] text-muted">Telefonunu kaybedersen bu kodlardan biriyle girebilirsin. Her kod bir kez çalışır. Parola yöneticine veya basılı olarak güvenli bir yere kaydet.</p>
                    <ul class="mt-4 grid gap-x-8 gap-y-1.5 font-mono text-[14.5px] font-semibold whitespace-nowrap tabular-nums sm:grid-cols-2" x-ref="codes">
                        @foreach ($user->recoveryCodes() as $code)<li>{{ $code }}</li>@endforeach
                    </ul>
                    <x-ui.button type="button" variant="secondary" size="sm" icon="check" class="mt-4" x-on:click="navigator.clipboard?.writeText([...$refs.codes.children].map(li => li.textContent).join('\n')); copied = true; $dispatch('toast', { message: 'Kurtarma kodları kopyalandı.' })">
                        <span x-text="copied ? 'Kopyalandı' : 'Tümünü kopyala'">Tümünü kopyala</span>
                    </x-ui.button>
                </div>
            @endif
            <div class="mt-6 flex flex-wrap gap-2">
                <form method="POST" action="{{ route('two-factor.regenerate-recovery-codes') }}">@csrf
                    <x-ui.button variant="secondary" size="sm" icon="sparkle">Yeni kurtarma kodları üret</x-ui.button>
                </form>
                <form method="POST" action="{{ route('two-factor.disable') }}" x-data x-on:submit="if (! confirm({{ Js::from($user->isStaff() ? 'Kapatırsan yönetim ve moderasyon yetkilerin yeniden açana kadar çalışmaz. Devam edilsin mi?' : 'İki adımlı doğrulama kapatılsın mı?') }})) $event.preventDefault()">@csrf @method('DELETE')
                    <x-ui.button variant="danger-ghost" size="sm">Kapat</x-ui.button>
                </form>
            </div>
        @else
            <form method="POST" action="{{ route('two-factor.enable') }}" class="mt-6">@csrf
                <x-ui.button icon="shield">Kurulumu başlat</x-ui.button>
            </form>
        @endif
    </section>

    {{-- Parola --}}
    <section aria-labelledby="parola" class="mt-6 rounded-[var(--radius-card)] border border-rule bg-surface p-6 shadow-page">
        <h2 id="parola" class="font-display text-[22px] font-semibold">Parolanı değiştir</h2>
        <form method="POST" action="{{ route('user-password.update') }}" class="mt-4 grid gap-4 sm:grid-cols-2">@csrf @method('PUT')
            @foreach ([['current_password', 'Mevcut parola', 'current-password', 'sm:col-span-2'], ['password', 'Yeni parola', 'new-password', ''], ['password_confirmation', 'Yeni parola (tekrar)', 'new-password', '']] as [$name, $label, $ac, $span])
                <div class="space-y-1.5 {{ $span }}">
                    <label for="p-{{ $name }}" class="block text-[13.5px] font-semibold">{{ $label }}</label>
                    <input id="p-{{ $name }}" name="{{ $name }}" type="password" autocomplete="{{ $ac }}" required
                        @if ($errors->updatePassword->has($name)) aria-invalid="true" aria-describedby="p-{{ $name }}-hata" @endif
                        class="block h-11 w-full rounded-[var(--radius-control)] border bg-surface px-3.5 text-[15px] focus:border-focus focus:ring-[3px] focus:ring-focus/25 focus:outline-none {{ $errors->updatePassword->has($name) ? 'border-danger' : 'border-line-strong' }}">
                    @if ($errors->updatePassword->has($name))
                        <p id="p-{{ $name }}-hata" class="flex items-center gap-1.5 text-[13px] font-medium text-danger" role="alert"><x-ui.icon name="x" :size="14" /> {{ $errors->updatePassword->first($name) }}</p>
                    @endif
                </div>
            @endforeach
            <div class="sm:col-span-2"><x-ui.button icon="check">Parolayı değiştir</x-ui.button></div>
        </form>
    </section>
</x-layouts.app>
