<x-layouts.app title="Aile">
    <x-ui.page-header eyebrow="Aile bağı" title="Aile">
        <x-slot:lead>
            @if ($isStudent)
                Velin seninle EduSocial'da yalnız bu bağ üzerinden, okul onayladıktan sonra mesajlaşabilir. Başkalarıyla yazışmalarını, beğenilerini veya defterini göremez.
            @else
                Çocuğunuzun verdiği kodu girin. Okul yönetimi bağı onayladığında onunla buradan mesajlaşabilirsiniz.
            @endif
        </x-slot:lead>
    </x-ui.page-header>

    @if ($isStudent)
        <section aria-labelledby="davet-baslik" class="margin-card margin-note p-6 pl-8">
            <h2 id="davet-baslik" class="font-display text-[21px] font-semibold">Velini davet et</h2>

            @if (session('invite_code'))
                <div class="mt-4 rounded-[var(--radius-card)] border-2 border-dashed border-brand/50 bg-brand-soft px-5 py-5" x-data="{ copied: false }">
                    <p class="eyebrow">Davet kodun · yalnız şimdi görünür</p>
                    <p class="mt-2 flex flex-wrap items-center gap-4">
                        <output class="font-mono text-[34px] leading-none font-semibold tracking-[0.12em] text-ink select-all" x-ref="code">{{ session('invite_code') }}</output>
                        <x-ui.button type="button" variant="secondary" size="sm" icon="check" x-on:click="navigator.clipboard?.writeText($refs.code.textContent.trim()); copied = true; $dispatch('toast', { message: 'Kod kopyalandı.' })">
                            <span x-text="copied ? 'Kopyalandı' : 'Kopyala'">Kopyala</span>
                        </x-ui.button>
                    </p>
                    <p class="mt-3 text-[14px] text-muted">Kodu yalnız velinle, yüz yüze veya telefonda paylaş. {{ \App\Models\GuardianInvite::TTL_HOURS }} saat geçerli ve tek kullanımlık. Sayfadan ayrılınca bir daha gösterilmez; kaybedersen yenisini oluşturabilirsin.</p>
                </div>
            @elseif ($activeInvite)
                <p class="mt-2 text-[14.5px] text-muted">Geçerli bir kodun var; <strong class="text-ink">{{ $activeInvite->expires_at->diffForHumans() }}</strong> sona erecek. Yeni kod oluşturursan eskisi hemen geçersiz olur.</p>
            @else
                <p class="mt-2 text-[14.5px] text-muted">Bir kod oluştur ve velinle paylaş. Velin kendi veli hesabıyla girip kodu yazdığında bağ okul onayına düşer.</p>
            @endif

            @error('invite')<p class="mt-3 flex items-center gap-1.5 text-[13.5px] font-medium text-danger" role="alert"><x-ui.icon name="x" :size="14" /> {{ $message }}</p>@enderror

            <form method="POST" action="{{ route('family.invite') }}" class="mt-5">@csrf
                <x-ui.button :variant="session('invite_code') || $activeInvite ? 'secondary' : 'primary'" icon="sparkle">{{ session('invite_code') || $activeInvite ? 'Yeni kod oluştur' : 'Davet kodu oluştur' }}</x-ui.button>
            </form>
        </section>

        <section aria-labelledby="veliler-baslik" class="mt-8">
            <h2 id="veliler-baslik" class="font-display mb-3 text-[21px] font-semibold">Bağlı velilerin</h2>
            @include('family._links', ['links' => $guardians, 'other' => 'guardian', 'empty' => 'Henüz bağlı velin yok.'])
            <p class="mt-3 text-[13.5px] text-muted">Tanımadığın biri listede görünüyorsa bağı hemen kaldır ve güvendiğin bir öğretmene haber ver.</p>
        </section>
    @endif

    @if ($isParent)
        <section aria-labelledby="kod-baslik" class="margin-card margin-note p-6 pl-8 {{ $isStudent ? 'mt-10' : '' }}">
            <h2 id="kod-baslik" class="font-display text-[21px] font-semibold">Çocuğunuzla bağlanın</h2>
            <p class="mt-1 text-[14.5px] text-muted">Kodu çocuğunuz kendi hesabındaki Aile sayfasından oluşturur.</p>
            <form method="POST" action="{{ route('family.redeem') }}" class="mt-5 grid gap-4 sm:grid-cols-2">@csrf
                <x-ui.field label="Davet kodu" name="code">
                    <x-ui.input name="code" placeholder="ABCD-EF23" autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="20" required class="font-mono tracking-[0.1em] uppercase" />
                </x-ui.field>
                <x-ui.field label="Yakınlığınız" name="relation">
                    <x-ui.select name="relation" :options="$relations" placeholder="Seçin" required />
                </x-ui.field>
                <x-ui.button icon="send" class="justify-self-start sm:col-span-2">Bağlan</x-ui.button>
            </form>
        </section>

        <section aria-labelledby="cocuklar-baslik" class="mt-8">
            <h2 id="cocuklar-baslik" class="font-display mb-3 text-[21px] font-semibold">Çocuklarınız</h2>
            @include('family._links', ['links' => $children, 'other' => 'student', 'empty' => 'Henüz bağlı çocuğunuz yok.'])
        </section>
    @endif
</x-layouts.app>
