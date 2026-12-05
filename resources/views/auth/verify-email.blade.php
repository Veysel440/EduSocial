<x-layouts.guest title="E-postanı doğrula">
    <p class="eyebrow">Son bir adım</p>
    <h1 class="font-display mt-2 text-[34px] leading-tight font-semibold">E-postanı <span class="highlight">doğrula.</span></h1>
    <p class="mt-3 text-muted"><strong class="text-ink">{{ auth()->user()->email }}</strong> adresine bir doğrulama bağlantısı gönderdik. Bağlantıya tıkladığında defterin açılır.</p>
    <p class="mt-2 text-[14px] text-muted">Gelen kutunda yoksa istenmeyen klasörüne bak. Bağlantı 60 dakika geçerli.</p>

    @if (session('status') === 'verification-link-sent')
        <p class="mt-6 rounded-[var(--radius-control)] bg-brand-soft px-4 py-3 text-[14px]" role="status">Yeni bir doğrulama bağlantısı gönderildi.</p>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="mt-8">@csrf
        <x-ui.button class="w-full" size="lg" icon="send">Bağlantıyı yeniden gönder</x-ui.button>
    </form>
    <div class="mt-5 flex items-center justify-between text-[14px]">
        <span class="text-muted">Adres yanlış mı? Çıkış yapıp doğru adresle kaydol.</span>
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button class="font-semibold text-muted hover:text-ink">Çıkış</button>
        </form>
    </div>
</x-layouts.guest>
