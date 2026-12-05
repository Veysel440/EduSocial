<x-layouts.app title="Mesajlar" :wide="true">
    <x-ui.page-header eyebrow="Birebir" title="Mesajlar" />

    <div class="grid min-h-[560px] overflow-hidden rounded-[var(--radius-card)] border border-rule bg-surface shadow-page md:grid-cols-[300px_1fr]">
        {{-- Konuşmalar --}}
        <aside class="border-b border-rule md:border-r md:border-b-0" aria-label="Konuşmalar">
            <div class="relative border-b border-rule p-3" x-data="peoplePicker(@js(route('people.search')))">
                <label for="kisi-ara" class="sr-only">Mesaj göndermek için kişi ara</label>
                <x-ui.icon name="search" :size="17" class="pointer-events-none absolute top-1/2 left-6 -translate-y-1/2 text-muted" />
                <input id="kisi-ara" type="search" x-model="q" x-on:input.debounce.300ms="search()" x-on:keydown.escape="open = false" placeholder="Yeni konuşma: kişi ara"
                    class="h-10 w-full rounded-full border border-line bg-canvas pr-3 pl-10 text-[14px] focus:border-focus focus:ring-[3px] focus:ring-focus/25 focus:outline-none" autocomplete="off">
                <ul x-show="open" x-cloak x-on:click.outside="open = false" class="absolute inset-x-3 top-full z-20 mt-1 max-h-72 overflow-auto rounded-[var(--radius-control)] border border-rule bg-surface p-1 shadow-lift">
                    <template x-for="p in results" :key="p.id">
                        <li><a x-bind:href="'{{ route('messages.index') }}?kisi=' + p.id" class="flex items-center gap-2.5 rounded-md px-2.5 py-2 hover:bg-surface-sunk">
                            <span class="grid h-8 w-8 place-items-center rounded-full bg-brand-soft text-[12px] font-bold" x-text="p.initials"></span>
                            <span class="min-w-0"><span class="block truncate text-[14px] font-semibold" x-text="p.name"></span><span class="block text-[12px] text-muted" x-text="p.role ?? ''"></span></span>
                        </a></li>
                    </template>
                    <li x-show="results.length === 0" class="px-3 py-2 text-[13px] text-muted">Kimse bulunamadı.</li>
                </ul>
            </div>

            <ul class="max-h-[500px] overflow-y-auto">
                @forelse ($conversations as $m)
                    @php $other = $m->sender_id === auth()->id() ? $m->receiver : $m->sender; $unread = $unreadBySender[$other->id] ?? 0; @endphp
                    <li><a href="{{ route('messages.index', ['kisi' => $other->id]) }}" @if ($partner?->is($other)) aria-current="true" @endif
                        class="flex items-center gap-3 px-4 py-3 {{ $partner?->is($other) ? 'bg-brand-soft' : 'hover:bg-surface-sunk' }}">
                        <x-ui.avatar :user="$other" :size="38" />
                        <span class="min-w-0 flex-1">
                            <span class="flex items-baseline justify-between gap-2"><span class="truncate text-[14.5px] font-semibold">{{ $other->name }}</span><span class="shrink-0 text-[12px] text-muted">{{ $m->created_at->shortAbsoluteDiffForHumans() }}</span></span>
                            <span class="block truncate text-[13px] {{ $unread ? 'font-semibold text-ink' : 'text-muted' }}">{{ $m->sender_id === auth()->id() ? 'Sen: ' : '' }}{{ $m->message_text }}</span>
                        </span>
                        @if ($unread)<span class="rounded-full bg-danger px-1.5 text-[11px] leading-5 font-bold text-white">{{ $unread }}</span>@endif
                    </a></li>
                @empty
                    <li class="px-5 py-8 text-center text-[14px] text-muted">Henüz konuşma yok. Yukarıdan birini ara.</li>
                @endforelse
            </ul>
        </aside>

        {{-- Seçili konuşma --}}
        <section class="flex min-h-0 flex-col" aria-label="Konuşma">
            @if ($partner)
                <header class="flex items-center gap-3 border-b border-rule px-5 py-3.5">
                    <x-social.author :user="$partner" :size="36" />
                </header>
                <ol class="flex-1 space-y-2 overflow-y-auto bg-canvas/60 px-5 py-5">
                    @forelse ($thread as $m)
                        @php $mine = $m->sender_id === auth()->id(); @endphp
                        <li class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-[78%] rounded-2xl px-3.5 py-2 text-[15px] leading-relaxed shadow-sm {{ $mine ? 'rounded-br-md bg-brand text-brand-ink' : 'rounded-bl-md border border-rule bg-surface' }}">
                                <p class="whitespace-pre-line break-words">{{ $m->message_text }}</p>
                                <span class="mt-0.5 flex items-center justify-end gap-2 text-[11px]">
                                    @unless ($mine)<x-social.report-button type="message" :id="$m->id" compact class="text-[11px]! opacity-70 hover:opacity-100" />@endunless
                                    <time class="opacity-70" datetime="{{ $m->created_at->toIso8601String() }}">{{ $m->created_at->format('H:i') }}</time>
                                </span>
                            </div>
                        </li>
                    @empty
                        <li class="font-display py-10 text-center text-[17px] text-muted italic">İlk mesajı yaz.</li>
                    @endforelse
                </ol>
                @if ($sendCheck?->allowed())
                    <form method="POST" action="{{ route('messages.store', $partner) }}" class="flex items-end gap-2 border-t border-rule p-3">
                        @csrf
                        <label for="mesaj" class="sr-only">Mesaj</label>
                        <textarea id="mesaj" name="message_text" rows="1" required maxlength="2000" placeholder="Mesaj yaz…"
                            class="max-h-40 min-h-11 flex-1 resize-y rounded-[var(--radius-control)] border border-line-strong bg-surface px-3.5 py-2.5 text-[15px] focus:border-focus focus:ring-[3px] focus:ring-focus/25 focus:outline-none">{{ old('message_text') }}</textarea>
                        <x-ui.button size="icon" aria-label="Gönder"><x-ui.icon name="send" :size="18" /></x-ui.button>
                    </form>
                @else
                    <p class="flex items-start gap-2.5 border-t border-rule bg-surface-sunk px-5 py-4 text-[14px] text-muted" role="note">
                        <x-ui.icon name="shield" :size="18" class="mt-0.5 text-success" /> {{ $sendCheck?->message() }}
                    </p>
                @endif
            @else
                <div class="grid flex-1 place-items-center p-10 text-center">
                    <div>
                        <x-ui.icon name="mail" :size="34" class="mx-auto text-faint" />
                        <p class="font-display mt-3 text-[20px] font-semibold">Bir konuşma seç</p>
                        <p class="mt-1 text-[14px] text-muted">Ya da soldan yeni birini ara.</p>
                    </div>
                </div>
            @endif
        </section>
    </div>
</x-layouts.app>
