<x-layouts.app title="Akış">
    <x-ui.page-header eyebrow="{{ now()->translatedFormat('l, j F') }}" title="Akış">
        <x-slot:lead>Notlar, sorular ve duyurular — en yeniden eskiye, algoritmasız.</x-slot:lead>
    </x-ui.page-header>

    <x-social.composer :can-announce="auth()->user()->can('create', [\App\Models\Post::class, \App\Enums\PostType::Announcement])" />

    {{-- Süzgeçler: kitle ve tür --}}
    <div class="mt-7 mb-4 flex flex-wrap items-center gap-x-5 gap-y-3">
        <nav class="flex flex-wrap gap-1" aria-label="Kitleye göre süz">
            @php $filters = ['' => 'Herkes'] + \App\Enums\AudienceRole::options(); @endphp
            @foreach ($filters as $value => $label)
                @php $on = ($audience?->value ?? '') === $value; @endphp
                <a href="{{ route('feed', array_filter(['kitle' => $value, 'tur' => $type?->value])) }}" @if ($on) aria-current="true" @endif
                    class="rounded-full px-3 py-1.5 text-[13.5px] font-semibold transition-colors {{ $on ? 'bg-ink text-canvas' : 'text-muted hover:bg-surface hover:text-ink' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <nav class="flex gap-1 sm:ml-auto" aria-label="Türe göre süz">
            @foreach (\App\Enums\PostType::cases() as $t)
                @php $on = $type === $t; @endphp
                <a href="{{ route('feed', array_filter(['kitle' => $audience?->value, 'tur' => $on ? null : $t->value])) }}" @if ($on) aria-current="true" @endif
                    class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[12.5px] font-semibold {{ $on ? 'border-ink text-ink' : 'border-line text-muted hover:text-ink' }}">
                    <span class="h-3 w-[3px] rounded-full margin-{{ $t->tone() }}" style="background: var(--margin)"></span>{{ $t->label() }}
                </a>
            @endforeach
        </nav>
    </div>

    <x-social.feed-list :posts="$posts" empty="Bu sayfa henüz boş." empty-note="İlk notu sen yaz.">
        Süzgeçleri temizleyebilir ya da yukarıdan bir gönderi paylaşabilirsin.
    </x-social.feed-list>

    <x-slot:aside>
        <section class="rounded-[var(--radius-card)] border border-rule bg-surface p-5 shadow-page">
            <h2 class="font-display text-[19px] font-semibold">Kenar çizgisinin dili</h2>
            <ul class="mt-3 space-y-3 text-[14px] text-muted">
                @foreach (\App\Enums\PostType::cases() as $t)
                    <li class="flex gap-3">
                        <span class="mt-1 h-5 w-[3px] shrink-0 rounded-full margin-{{ $t->tone() }}" style="background: var(--margin)"></span>
                        <span><strong class="text-ink">{{ $t->label() }}.</strong>
                            {{ match ($t) { \App\Enums\PostType::Note => 'Öğrendiğin bir şey, bir kaynak, bir fikir.', \App\Enums\PostType::Question => 'Takıldığın yer. Cevaplar yorumlarda.', \App\Enums\PostType::Announcement => 'Doğrulanmış eğitimcilerden.' } }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
        <p class="font-display mt-6 px-1 text-[17px] leading-snug text-muted italic">“Bir konuyu kendi cümlelerinle anlatabiliyorsan, onu öğrenmişsindir.”</p>
    </x-slot:aside>
</x-layouts.app>
