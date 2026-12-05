{{-- $links: GuardianLink koleksiyonu; $other: karşı tarafın ilişki adı (guardian|student) --}}
@if ($links->isEmpty())
    <p class="graph-paper rounded-[var(--radius-card)] border border-rule px-5 py-6 font-display text-[16px] text-muted italic">{{ $empty }}</p>
@else
    <ul class="overflow-hidden rounded-[var(--radius-card)] border border-rule bg-surface shadow-page">
        @foreach ($links as $link)
            @php $person = $link->{$other}; @endphp
            <li class="flex flex-wrap items-center gap-3 px-5 py-4 [&+&]:border-t [&+&]:border-rule">
                <x-ui.avatar :user="$person" :size="42" />
                <span class="min-w-0 flex-1">
                    <span class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('profile.show', $person) }}" class="truncate font-semibold hover:text-brand">{{ $person->name }}</a>
                        @if ($link->isActive())
                            <x-ui.badge tone="brand" icon="check">Onaylı</x-ui.badge>
                        @else
                            <x-ui.badge tone="outline">Okul onayı bekliyor</x-ui.badge>
                        @endif
                    </span>
                    <span class="block text-[13px] text-muted">{{ $other === 'guardian' ? $link->relation->label() : 'Yakınlık: '.$link->relation->label() }} · {{ $link->isActive() ? $link->verified_at->translatedFormat('j F Y').' tarihinde onaylandı' : $link->created_at->diffForHumans().' istendi' }}</span>
                </span>
                <span class="flex items-center gap-2">
                    @if ($link->isActive())
                        <x-ui.button variant="secondary" size="sm" icon="mail" :href="route('messages.index', ['kisi' => $person->id])">Mesaj</x-ui.button>
                    @endif
                    <form method="POST" action="{{ route('family.destroy', $link) }}" x-data x-on:submit="if (! confirm('{{ $person->name }} ile aile bağı kaldırılsın mı?')) $event.preventDefault()">@csrf @method('DELETE')
                        <x-ui.button variant="danger-ghost" size="sm">{{ $link->isActive() ? 'Bağı kaldır' : 'İsteği iptal et' }}</x-ui.button>
                    </form>
                </span>
            </li>
        @endforeach
    </ul>
@endif
