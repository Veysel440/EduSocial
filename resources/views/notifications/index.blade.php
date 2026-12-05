<x-layouts.app title="Bildirimler">
    <x-ui.page-header eyebrow="Gelen kutusu" title="Bildirimler">
        @if (auth()->user()->unreadNotifications()->exists())
            <x-slot:actions>
                <form method="POST" action="{{ route('notifications.read-all') }}">@csrf
                    <x-ui.button variant="secondary" size="sm" icon="check">Tümünü okundu say</x-ui.button>
                </form>
            </x-slot:actions>
        @endif
    </x-ui.page-header>

    @if ($notifications->isEmpty())
        <x-ui.empty title="Sessiz bir gün" icon="bell" note="Paylaştıkça burası canlanır.">Beğeniler, yorumlar ve mesajlar burada görünür.</x-ui.empty>
    @else
        <ul class="overflow-hidden rounded-[var(--radius-card)] border border-rule bg-surface shadow-page">
            @foreach ($notifications as $n)
                @php
                    $d = $n->data;
                    $actor = $actors[$d['actor_id'] ?? 0] ?? null;
                    [$icon, $text] = match ($d['kind'] ?? 'legacy') {
                        'post_liked' => ['heart', 'gönderini beğendi.'],
                        'post_commented' => ['comment', 'gönderine yorum yaptı.'],
                        'message_received' => ['mail', 'sana mesaj gönderdi.'],
                        'report_reviewed' => ['shield', (($d['outcome'] ?? '') === 'action_taken')
                            ? 'Bildirdiğin '.(\App\Enums\ReportSubject::tryFrom($d['reported'] ?? '')?->label() ?? 'içerik').' incelendi ve gerekli işlem yapıldı. Teşekkürler.'
                            : 'Bildirdiğin '.(\App\Enums\ReportSubject::tryFrom($d['reported'] ?? '')?->label() ?? 'içerik').' incelendi; topluluk kurallarına aykırı bulunmadı.'],
                        'guardian_requested' => ['users', 'senin kodunla veli olarak bağlanmak istedi. Okul onaylayınca bağ etkinleşir; tanımıyorsan Aile sayfasından hemen kaldır.'],
                        'guardian_approved' => ['users', 'ile aile bağınız okul tarafından onaylandı. Artık mesajlaşabilirsiniz.'],
                        default => ['bell', $d['text'] ?? 'Bildirim'],
                    };
                @endphp
                <li class="{{ $n->read_at ? '' : 'bg-highlight/12' }} [&+&]:border-t [&+&]:border-rule">
                    <form method="POST" action="{{ route('notifications.read', $n->id) }}">@csrf
                        <button class="flex w-full items-start gap-3.5 px-5 py-4 text-left hover:bg-surface-sunk">
                            <span class="relative">
                                @if ($actor)<x-ui.avatar :user="$actor" :size="38" />@else<span class="grid h-[38px] w-[38px] place-items-center rounded-full bg-surface-sunk text-muted"><x-ui.icon name="bell" :size="18" /></span>@endif
                                <span class="absolute -right-1 -bottom-1 grid h-5 w-5 place-items-center rounded-full bg-surface text-muted ring-1 ring-rule"><x-ui.icon :name="$icon" :size="12" /></span>
                            </span>
                            <span class="min-w-0 flex-1 text-[15px]">
                                @if ($actor)<strong class="font-semibold">{{ $actor->name }}</strong>@endif {{ $text }}
                                <span class="mt-0.5 block text-[13px] text-muted">{{ $n->created_at->diffForHumans() }}</span>
                            </span>
                            @unless ($n->read_at)<span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-danger"><span class="sr-only">okunmadı</span></span>@endunless
                        </button>
                    </form>
                </li>
            @endforeach
        </ul>
        <div class="mt-6">{{ $notifications->links() }}</div>
    @endif
</x-layouts.app>
