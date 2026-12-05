<!DOCTYPE html>
<html lang="tr">
<head><x-layouts.head title="Birlikte öğreniyoruz" /></head>
<body class="min-h-dvh">
    <header class="mx-auto flex max-w-[1120px] items-center justify-between px-5 py-6">
        <span class="font-display text-[26px] font-bold text-brand dark:text-ink">EduSocial<span class="text-highlight">.</span></span>
        <nav class="flex items-center gap-2">
            <x-ui.button variant="ghost" :href="route('login')">Giriş</x-ui.button>
            <x-ui.button :href="route('register')">Kayıt ol</x-ui.button>
        </nav>
    </header>

    <main class="mx-auto max-w-[1120px] px-5">
        <section class="grid items-center gap-12 py-14 lg:grid-cols-[1.1fr_1fr] lg:py-24">
            <div>
                <p class="eyebrow">Öğrenciler · Mezunlar · Veliler · Eğitimciler</p>
                <h1 class="font-display mt-4 text-[44px] leading-[1.04] font-semibold sm:text-[64px]">Sorular, notlar ve duyurular <span class="highlight">aynı defterde.</span></h1>
                <p class="mt-6 max-w-lg text-[18px] leading-relaxed text-muted">EduSocial, öğrenmeyi paylaşmak için tasarlanmış güvenli bir sosyal ağ. Beğeni yarışı yok, algoritma yok; anlatabildiğin kadar öğreniyorsun.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <x-ui.button size="lg" :href="route('register')">Defterini aç <x-ui.icon name="arrow-right" :size="18" /></x-ui.button>
                    <x-ui.button size="lg" variant="secondary" :href="route('design')">Tasarım kataloğu</x-ui.button>
                </div>
            </div>
            <div class="relative" aria-hidden="true">
                <div class="graph-paper absolute -inset-6 rounded-[28px] opacity-70"></div>
                <div class="relative space-y-3">
                    @foreach ([['question', 'Soru', 'Türev neden “anlık değişim hızı”?', 'Ece · Öğrenci', 'rotate-[-1.2deg]'], ['note', 'Not', 'Bugün öğrendiğim: Pomodoro’da mola, çalışmanın parçası.', 'Mert · Mezun', 'translate-x-6 rotate-[0.8deg]'], ['announcement', 'Duyuru', 'Perşembe 15.00: Fizik çalışma grubu, B-204.', 'Elif Öğretmen', 'rotate-[-0.4deg]']] as [$tone, $label, $text, $who, $tilt])
                        <div class="margin-card margin-{{ $tone }} {{ $tilt }} p-5 shadow-lift">
                            <p class="flex items-center justify-between text-[13px] text-muted"><span class="font-semibold text-ink">{{ $who }}</span><span class="rounded-md bg-surface-sunk px-1.5 text-[11px] font-bold tracking-wide uppercase">{{ $label }}</span></p>
                            <p class="mt-2 {{ $tone === 'question' ? 'font-display text-[19px] font-medium' : 'text-[15.5px]' }}">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </main>
</body>
</html>
