@php
    use App\Enums\AudienceRole;
    use App\Enums\PostType;
    use App\Models\AudienceMembership;
    use App\Models\Post;
    use App\Models\User;

    // Katalog için kalıcı olmayan örnek kayıtlar (veritabanına yazılmaz).
    $person = function (int $id, string $name, AudienceRole $role, bool $verified = true) {
        $u = (new User)->forceFill(['id' => $id, 'name' => $name, 'staff_role' => 'none']);
        $m = (new AudienceMembership)->forceFill(['role' => $role->value, 'verified_at' => $verified ? now() : null]);
        $u->setRelation('audienceRoles', collect([$m]));
        return $u;
    };
    $sample = function (int $id, User $u, PostType $type, string $text, int $likes, int $comments, bool $liked = false, bool $saved = false, string $ago = '25 minutes') {
        $p = (new Post)->forceFill([
            'id' => $id, 'user_id' => $u->id, 'type' => $type->value, 'content' => $text,
            'created_at' => now()->sub($ago), 'likes_count' => $likes, 'comments_count' => $comments,
            'liked_by_viewer' => $liked, 'bookmarked_by_viewer' => $saved,
        ]);
        $p->setRelation('user', $u);
        return $p;
    };
    $elif = $person(901, 'Elif Yıldız', AudienceRole::Educator);
    $ece = $person(902, 'Ece Kaya', AudienceRole::Student);
    $mert = $person(903, 'Mert Aydın', AudienceRole::Graduate);
    $posts = [
        $sample(9001, $elif, PostType::Announcement, "Perşembe 15.00'te fizik çalışma grubumuz B-204'te. Geçen haftanın sorularını birlikte çözeceğiz; defterlerinizi getirin.", 24, 6, false, true, '2 hours'),
        $sample(9002, $ece, PostType::Question, 'Türev neden “anlık değişim hızı” olarak anlatılıyor? Limit kısmını bir türlü sezgisel olarak oturtamadım.', 11, 4, true),
        $sample(9003, $mert, PostType::Note, "Bugün öğrendiğim: Pomodoro'da mola, çalışmanın parçası. 25 dakika odak, 5 dakika gerçekten uzaklaşmak; telefona bakmak mola sayılmıyor.", 38, 9, false, false, '1 day'),
    ];
    $palette = [
        ['--color-canvas', 'Sıcak kâğıt', 'Uygulama zemini', '#f6f2ec', '#13112a'],
        ['--color-surface', 'Sayfa', 'Kart ve panel', '#fffdfa', '#1c1938'],
        ['--color-ink', 'Çivit mürekkep', 'Ana metin', '#1d1a38', '#f3f0ff'],
        ['--color-muted', 'Kurşun kalem', 'İkincil metin', '#5a5677', '#ada8cf'],
        ['--color-brand', 'Çivit mavisi', 'Birincil eylem', '#3d2fb8', '#a99bff'],
        ['--color-brand-soft', 'Lavanta', 'Seçili durum', '#ece8ff', '#2c2760'],
        ['--color-highlight', 'Mercan', 'Vurgu, soru, rozet', '#ff6a4d', '#ff8a70'],
        ['--color-marker', 'Kalem izi', 'Metnin arkasındaki vurgu', '#ffc2b4', '#6b3a52'],
        ['--color-danger', 'Ahududu', 'Hata, silme', '#b42347', '#ff7f9c'],
        ['--color-rule', 'Defter çizgisi', 'Ayırıcı (dekoratif)', '#e4dee6', '#2b2750'],
    ];
    $contrast = [
        ['Mürekkep / Kâğıt', '#1d1a38', '#f6f2ec', '14.98:1'],
        ['Kurşun kalem / Kâğıt', '#5a5677', '#f6f2ec', '6.21:1'],
        ['Mürekkep / Mercan', '#1d1a38', '#ff6a4d', '5.90:1'],
        ['Beyaz / Çivit mavisi', '#ffffff', '#3d2fb8', '9.14:1'],
        ['Ay ışığı / Gece çividi', '#f3f0ff', '#13112a', '16.40:1'],
        ['Lila / Gece çividi', '#a99bff', '#13112a', '7.73:1'],
    ];
    $sections = ['ilkeler' => 'İlkeler', 'renk' => 'Renk', 'tipografi' => 'Tipografi', 'imzalar' => 'İmzalar', 'bilesenler' => 'Bileşenler', 'gonderi' => 'Gönderi kartı', 'kara-tahta' => 'Gece modu', 'erisilebilirlik' => 'Erişilebilirlik'];
@endphp
<!DOCTYPE html>
<html lang="tr">
<head><x-layouts.head title="Tasarım kataloğu" /></head>
<body class="min-h-dvh">
<header class="sticky top-0 z-30 border-b border-rule bg-canvas/90 backdrop-blur">
    <div class="mx-auto flex max-w-[1240px] items-center gap-6 px-5 py-3">
        <a href="{{ url('/') }}" class="font-display text-[20px] font-bold text-brand dark:text-ink">EduSocial<span class="text-highlight">.</span></a>
        <span class="hidden text-[13px] font-semibold text-muted sm:inline">Defter 2.1 · Mürekkep & Mercan</span>
        <button type="button" x-data="theme" x-on:click="toggle()" class="ml-auto inline-flex h-9 items-center gap-2 rounded-full border border-line px-3 text-[13px] font-semibold hover:bg-surface"
            x-bind:aria-label="dark ? 'Defter moduna geç' : 'Gece moduna geç'">
            <template x-if="dark"><x-ui.icon name="sun" :size="16" /></template>
            <template x-if="!dark"><x-ui.icon name="moon" :size="16" /></template>
            <span x-text="dark ? 'Defter' : 'Gece'">Gece</span>
        </button>
    </div>
</header>

<div class="mx-auto flex max-w-[1240px] gap-10 px-5">
    <nav class="sticky top-16 hidden h-fit w-44 shrink-0 py-10 lg:block" aria-label="Katalog bölümleri">
        <ol class="space-y-1 border-l border-rule">
            @foreach ($sections as $id => $label)
                <li><a href="#{{ $id }}" class="-ml-px block border-l-2 border-transparent py-1 pl-4 text-[14px] font-semibold text-muted hover:border-ink hover:text-ink">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} · {{ $label }}</a></li>
            @endforeach
        </ol>
    </nav>

    <main class="min-w-0 flex-1 py-10">
        {{-- Kapak --}}
        <section class="graph-paper relative overflow-hidden rounded-[22px] border border-rule px-8 py-14 sm:px-14">
            <p class="eyebrow">Tasarım sistemi · v2.1 · Aralık 2026</p>
            <h1 class="font-display mt-4 max-w-3xl text-[46px] leading-[1.02] font-semibold sm:text-[68px]">Defter <span class="highlight">2.1</span></h1>
            <p class="mt-5 max-w-2xl text-[18px] leading-relaxed text-muted">Zamansız bir dijital kütüphane gibi sakin; ama bir öğrencinin defteri kadar kişisel. İlkokul sınıfı değil, kampüs kitaplığı. Metafor süs değil, işlev taşır: kenar çizgisi türü, mercan kalem izi önemi, çizgili kâğıt yazma yerini anlatır. Çivit ciddiyeti taşır; mercan yalnız dikkat isteyen yerde.</p>
            <div class="mt-8 flex flex-wrap gap-2 text-[13px]">
                <x-ui.badge tone="brand">Tailwind CSS 4 · @theme token'ları</x-ui.badge>
                <x-ui.badge tone="brand">Blade bileşenleri</x-ui.badge>
                <x-ui.badge tone="brand">Alpine.js</x-ui.badge>
                <x-ui.badge tone="outline">WCAG 2.2 AA hedefi</x-ui.badge>
            </div>
        </section>

        {{-- 01 İlkeler --}}
        <section id="ilkeler" class="scroll-mt-20 pt-20">
            <p class="eyebrow">01</p>
            <h2 class="font-display mt-1 text-[34px] font-semibold">İlkeler</h2>
            <div class="mt-6 grid gap-4 md:grid-cols-3">
                @foreach ([
                    ['Metafor işlev taşır', 'Defter öğesi yalnız bir anlam kodluyorsa kullanılır. Süs için kareli kâğıt, tüy kalem, yapışkan not yok.'],
                    ['Okuma önce gelir', 'Gövde 15.5 px Instrument Sans, satır yüksekliği 1.6. El yazısı fontu yok; karakter Fraunces başlıklarından gelir.'],
                    ['Sakin akış', 'Kronolojik, sayfalı akış. Sonsuz kaydırma, seri ödülleri ve kırmızı sayaç yarışı yok; özellikle reşit olmayanlar için.'],
                ] as [$t, $d])
                    <div class="rounded-[var(--radius-card)] border border-rule bg-surface p-5 shadow-page">
                        <h3 class="font-display text-[20px] font-semibold">{{ $t }}</h3>
                        <p class="mt-2 text-[14.5px] text-muted">{{ $d }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 02 Renk --}}
        <section id="renk" class="scroll-mt-20 pt-20">
            <p class="eyebrow">02</p>
            <h2 class="font-display mt-1 text-[34px] font-semibold">Renk</h2>
            <p class="mt-2 max-w-2xl text-muted">Bileşenler ham hex değil, semantik token kullanır. Gece modu yalnız bu token'ların değerini değiştirir.</p>
            <div class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($palette as [$token, $name, $use, $light, $dark])
                    <div class="overflow-hidden rounded-[var(--radius-card)] border border-rule bg-surface shadow-page">
                        <div class="grid h-24 grid-cols-2">
                            <div style="background: {{ $light }}" class="flex items-end p-2"><span class="rounded bg-white/80 px-1.5 font-mono text-[11px] text-[#1d1a38]">{{ $light }}</span></div>
                            <div style="background: {{ $dark }}" class="flex items-end p-2"><span class="rounded bg-black/40 px-1.5 font-mono text-[11px] text-white">{{ $dark }}</span></div>
                        </div>
                        <div class="p-4">
                            <p class="font-display text-[17px] font-semibold">{{ $name }}</p>
                            <p class="text-[13px] text-muted">{{ $use }}</p>
                            <code class="mt-2 inline-block rounded bg-surface-sunk px-1.5 py-0.5 font-mono text-[12px]">{{ $token }}</code>
                        </div>
                    </div>
                @endforeach
            </div>

            <h3 class="font-display mt-10 text-[22px] font-semibold">Kontrast (WCAG 2.2, normal metin ≥ 4.5:1)</h3>
            <div class="mt-4 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($contrast as [$label, $fg, $bg, $ratio])
                    <div class="flex items-center justify-between rounded-[var(--radius-control)] p-4" style="background: {{ $bg }}; color: {{ $fg }}">
                        <span class="text-[15px] font-semibold">{{ $label }}</span>
                        <span class="font-mono text-[13px]">{{ $ratio }} ✓</span>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 03 Tipografi --}}
        <section id="tipografi" class="scroll-mt-20 pt-20">
            <p class="eyebrow">03</p>
            <h2 class="font-display mt-1 text-[34px] font-semibold">Tipografi</h2>
            <div class="mt-6 grid gap-4 lg:grid-cols-2">
                <div class="rounded-[var(--radius-card)] border border-rule bg-surface p-6 shadow-page">
                    <p class="eyebrow">Başlık · Fraunces (optik boyutlu serif)</p>
                    <p class="font-display mt-3 text-[56px] leading-none font-semibold">Ağ Ğğ Şş İı Öö Üü Çç</p>
                    <p class="font-display mt-3 text-[22px] italic">“Anlatabiliyorsan, öğreniyorsun.”</p>
                </div>
                <div class="rounded-[var(--radius-card)] border border-rule bg-surface p-6 shadow-page">
                    <p class="eyebrow">Gövde · Instrument Sans</p>
                    <p class="mt-3 text-[40px] leading-none font-semibold">Ağ Ğğ Şş İı Öö Üü Çç</p>
                    <p class="mt-3 text-[15.5px] text-muted">Yerel olarak paketlenir (@fontsource); Google Fonts'a istek gitmez. Türkçe glifler latin-ext alt kümesinde.</p>
                </div>
            </div>
            <div class="mt-4 divide-y divide-rule rounded-[var(--radius-card)] border border-rule bg-surface shadow-page">
                @foreach ([['Görüntü', 'font-display text-[56px] leading-[1.02] font-semibold', '56 / Fraunces 600'], ['Sayfa başlığı', 'font-display text-[36px] leading-[1.1] font-semibold', '36 / Fraunces 600'], ['Bölüm', 'font-display text-[22px] font-semibold', '22 / Fraunces 600'], ['Soru gövdesi', 'font-display text-[18px] font-medium', '18 / Fraunces 500'], ['Gövde', 'text-[15.5px]', '15.5 / Instrument 400'], ['Yardımcı', 'text-[13px] text-muted', '13 / Instrument 400'], ['Üst etiket', 'eyebrow', '11 / 600 · 0.14em']] as [$name, $cls, $spec])
                    <div class="flex flex-wrap items-baseline gap-x-6 gap-y-1 px-6 py-4">
                        <span class="w-36 shrink-0 font-mono text-[12px] text-muted">{{ $spec }}</span>
                        <span class="{{ $cls }}">{{ $name }} — Birlikte öğreniyoruz</span>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 04 İmzalar --}}
        <section id="imzalar" class="scroll-mt-20 pt-20">
            <p class="eyebrow">04</p>
            <h2 class="font-display mt-1 text-[34px] font-semibold">Dört imza</h2>
            <p class="mt-2 max-w-2xl text-muted">EduSocial'ı tek bakışta tanıtan öğeler. Her biri bir işi yapar; birlikte ölçülü kullanılır.</p>

            <div class="mt-6 grid gap-4 lg:grid-cols-2">
                <div class="rounded-[var(--radius-card)] border border-rule bg-surface p-6 shadow-page">
                    <h3 class="font-display text-[20px] font-semibold">1 · Kenar çizgisi</h3>
                    <p class="mt-1 text-[14px] text-muted">Kartın solundaki 2.5 px çizgi gönderi türünü kodlar. Anlam yalnız renkte kalmaz: yanında her zaman ikon + etiket var.</p>
                    <div class="mt-5 space-y-2.5">
                        @foreach (PostType::cases() as $t)
                            <div class="margin-card margin-{{ $t->tone() }} flex items-center justify-between p-3.5 pr-4">
                                <span class="text-[14.5px]">{{ $t->label() }} kartı</span><x-social.type-tag :type="$t" />
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="rounded-[var(--radius-card)] border border-rule bg-surface p-6 shadow-page">
                    <h3 class="font-display text-[20px] font-semibold">2 · Mercan kalem izi</h3>
                    <p class="mt-1 text-[14px] text-muted">Yalnız arka plan çizer, düzeni kaydırmaz. Sayfada en çok bir kez; etkin gezinme öğesinde ve kahraman başlıkta.</p>
                    <p class="font-display mt-6 text-[30px] leading-tight font-semibold">Bugün ne <span class="highlight">öğrendin?</span></p>
                    <p class="group mt-5 cursor-default text-[16px]" tabindex="0">Üzerine gel: <span class="highlight highlight-draw font-semibold">kalem çizilir</span> (hareket azaltmada sabit).</p>
                </div>
                <div class="rounded-[var(--radius-card)] border border-rule bg-surface p-6 shadow-page">
                    <h3 class="font-display text-[20px] font-semibold">3 · Çizgili kâğıt</h3>
                    <p class="mt-1 text-[14px] text-muted">Yalnız yazma alanlarında. Çizgiler metin satırına hizalıdır; “buraya yaz” der.</p>
                    <label for="demo-ruled" class="sr-only">Örnek yazma alanı</label>
                    <textarea id="demo-ruled" rows="4" class="ruled mt-4 block w-full resize-none border-0 bg-transparent px-0 py-2 text-[16px] focus:outline-none">Newton'un ikinci yasası: F = m·a
Kuvvet arttıkça ivme artar;
kütle arttıkça azalır.</textarea>
                </div>
                <div class="rounded-[var(--radius-card)] border border-rule bg-surface p-6 shadow-page">
                    <h3 class="font-display text-[20px] font-semibold">4 · Kareli kâğıt</h3>
                    <p class="mt-1 text-[14px] text-muted">Yalnız boş durumlarda ve kapak alanlarında; asla okunacak metnin arkasında değil.</p>
                    <div class="graph-paper mt-4 grid h-36 place-items-center rounded-[var(--radius-control)] border border-dashed border-line">
                        <span class="font-display text-[18px] text-muted italic">boş sayfa, yeni başlangıç</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- 05 Bileşenler --}}
        <section id="bilesenler" class="scroll-mt-20 pt-20">
            <p class="eyebrow">05</p>
            <h2 class="font-display mt-1 text-[34px] font-semibold">Bileşenler</h2>
            <p class="mt-2 text-muted"><code class="font-mono text-[13px]">resources/views/components/ui/*</code> — her durum (hover, odak, devre dışı, hata) tanımlı.</p>

            <div class="mt-6 space-y-4">
                <div class="rounded-[var(--radius-card)] border border-rule bg-surface p-6 shadow-page">
                    <h3 class="eyebrow">x-ui.button · çeşitler</h3>
                    <div class="mt-4 flex flex-wrap items-center gap-2.5">
                        <x-ui.button type="button" icon="send">Birincil</x-ui.button>
                        <x-ui.button type="button" variant="secondary">İkincil</x-ui.button>
                        <x-ui.button type="button" variant="ghost">Hayalet</x-ui.button>
                        <x-ui.button type="button" variant="highlight" icon="sparkle">Vurgu</x-ui.button>
                        <x-ui.button type="button" variant="danger" icon="trash">Sil</x-ui.button>
                        <x-ui.button type="button" variant="danger-ghost">Kaldır</x-ui.button>
                        <x-ui.button type="button" disabled>Devre dışı</x-ui.button>
                    </div>
                    <h3 class="eyebrow mt-6">boyutlar</h3>
                    <div class="mt-4 flex flex-wrap items-center gap-2.5">
                        <x-ui.button type="button" size="sm">Küçük · 36</x-ui.button>
                        <x-ui.button type="button">Orta · 44</x-ui.button>
                        <x-ui.button type="button" size="lg">Büyük · 48</x-ui.button>
                        <x-ui.button type="button" size="icon" variant="secondary" aria-label="Ara"><x-ui.icon name="search" :size="18" /></x-ui.button>
                    </div>
                </div>

                <div class="grid gap-4 lg:grid-cols-2">
                    <div class="space-y-4 rounded-[var(--radius-card)] border border-rule bg-surface p-6 shadow-page">
                        <h3 class="eyebrow">x-ui.field + input / select / textarea</h3>
                        <x-ui.field label="E-posta" name="demo_email" hint="Okul e-postanı kullanabilirsin.">
                            <x-ui.input name="demo_email" type="email" placeholder="ad@okul.edu.tr" />
                        </x-ui.field>
                        <x-ui.field label="Sınıf" name="demo_class">
                            <x-ui.select name="demo_class" :options="['9' => '9. sınıf', '10' => '10. sınıf', '11' => '11. sınıf', '12' => '12. sınıf']" placeholder="Seç" />
                        </x-ui.field>
                        <x-ui.field label="Ad soyad (hata durumu)" name="demo_name">
                            <x-ui.input name="demo_name" />
                        </x-ui.field>
                    </div>
                    <div class="space-y-5 rounded-[var(--radius-card)] border border-rule bg-surface p-6 shadow-page">
                        <h3 class="eyebrow">x-ui.badge</h3>
                        <div class="flex flex-wrap gap-2">
                            <x-ui.badge>Nötr</x-ui.badge><x-ui.badge tone="brand">Öğrenci</x-ui.badge><x-ui.badge tone="brand" icon="shield">Eğitimci</x-ui.badge>
                            <x-ui.badge tone="highlight" icon="shield">Yönetici</x-ui.badge><x-ui.badge tone="outline">Doğrulama bekliyor</x-ui.badge><x-ui.badge tone="danger">Kaldırıldı</x-ui.badge>
                        </div>
                        <h3 class="eyebrow">x-ui.avatar · fotoğrafsız baş harfler</h3>
                        <div class="flex items-end gap-3">
                            @foreach ([[$elif, 56], [$ece, 44], [$mert, 36], [$elif, 28]] as [$u, $s])<x-ui.avatar :user="$u" :size="$s" />@endforeach
                        </div>
                        <h3 class="eyebrow">x-social.author</h3>
                        <x-social.author :user="$elif" :time="now()->subMinutes(25)" />
                    </div>
                </div>

                <x-ui.empty title="Defterin henüz boş" icon="bookmark" note="Güzel bir not görünce, deftere ekle.">
                    x-ui.empty — boş durumlar asıl bilgiyi okunaklı fontla verir; Fraunces italik not yalnız sıcaklık katar.
                    <x-slot:actions><x-ui.button type="button" variant="secondary">Akışa git</x-ui.button></x-slot:actions>
                </x-ui.empty>
            </div>
        </section>

        {{-- 06 Gönderi kartı --}}
        <section id="gonderi" class="scroll-mt-20 pt-20">
            <p class="eyebrow">06</p>
            <h2 class="font-display mt-1 text-[34px] font-semibold">Gönderi kartı ve yazma alanı</h2>
            <p class="mt-2 max-w-2xl text-muted">Beğeni ve deftere ekleme iyimser çalışır: hemen değişir, hata olursa geri alınır, sunucunun sayısı son sözü söyler. (Bu sayfada oturum olmadığı için tıklama hata bildirimini gösterir.)</p>
            <div class="mt-6 max-w-[680px] space-y-4">
                @foreach ($posts as $post)<x-social.post-card :post="$post" />@endforeach
            </div>
        </section>

        {{-- 07 Gece --}}
        <section id="kara-tahta" class="scroll-mt-20 pt-20">
            <p class="eyebrow">07</p>
            <h2 class="font-display mt-1 text-[34px] font-semibold">Gece modu</h2>
            <p class="mt-2 max-w-2xl text-muted">Karanlık mod ayrı bir tema değil, aynı token'ların gece değerleri. Çivit mavisi lilaya açılır, mercan yumuşar; açık temanın tersi değil, ayrı kurgulanmış bir gece.</p>
            <div class="mt-6 grid gap-4 lg:grid-cols-2">
                @foreach (['light' => 'Defter', 'dark' => 'Gece'] as $mode => $label)
                    <div data-theme="{{ $mode }}" class="rounded-[22px] bg-canvas p-5 text-ink ring-1 ring-rule">
                        <p class="eyebrow mb-3">{{ $label }}</p>
                        <div class="space-y-3">
                            <x-social.post-card :post="$posts[1]" />
                            <div class="flex gap-2"><x-ui.button type="button" icon="send">Paylaş</x-ui.button><x-ui.button type="button" variant="secondary">Vazgeç</x-ui.button></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 08 Erişilebilirlik --}}
        <section id="erisilebilirlik" class="scroll-mt-20 pt-20 pb-24">
            <p class="eyebrow">08</p>
            <h2 class="font-display mt-1 text-[34px] font-semibold">Erişilebilirlik ve yapılmayacaklar</h2>
            <div class="mt-6 grid gap-4 lg:grid-cols-2">
                <ul class="space-y-2.5 rounded-[var(--radius-card)] border border-rule bg-surface p-6 text-[14.5px] shadow-page">
                    @foreach (['Metin kontrastı ≥ 4.5:1, anlamlı kontrol kenarı ≥ 3:1', 'Her etkileşimli öğede görünür odak halkası (koyu mercan, çivit düğmelerde de ayırt edilir)', 'Dokunma hedefi en az 36 px; birincil eylemler 44 px', 'Tür, okunmamış ve hata bilgisi hiçbir zaman yalnız renkle verilmez', 'prefers-reduced-motion: kalem çizimi ve geçişler kapanır', '“İçeriğe geç” bağlantısı, aria-current, aria-pressed, aria-live bildirimleri', '320 px genişlikte yatay kaydırma yok; mobilde alt gezinme'] as $item)
                        <li class="flex gap-2.5"><x-ui.icon name="check" :size="18" class="mt-0.5 text-success" />{{ $item }}</li>
                    @endforeach
                </ul>
                <ul class="space-y-2.5 rounded-[var(--radius-card)] border border-danger/25 bg-danger-soft/50 p-6 text-[14.5px]">
                    @foreach (['Gövde, menü veya formda el yazısı fontu', 'Her kartı yapışkan nota çevirmek; sayfa çevirme animasyonu', 'Sarıyı birincil buton zemini yapmak (açık modda) veya beyaz metinle kullanmak', 'Kareli dokuyu okunacak metnin arkasına koymak', 'Blade içinde ham hex renk; her zaman semantik token', 'Sonsuz kaydırma, seri ödülleri, beğeni sayısını öne çıkarmak'] as $item)
                        <li class="flex gap-2.5"><x-ui.icon name="x" :size="18" class="mt-0.5 text-danger" />{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        </section>
    </main>
</div>
<x-layouts.toaster />
</body>
</html>
