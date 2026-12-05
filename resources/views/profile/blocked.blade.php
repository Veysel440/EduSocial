<x-layouts.app title="Engellediğin kişiler">
    <x-ui.page-header eyebrow="Güvenlik" title="Engellediğin kişiler">
        <x-slot:lead>Engellediğin kişiyle birbirinizin gönderilerini görmez, yorum yapamaz ve mesajlaşamazsınız. Karşı tarafa bildirim gitmez.</x-slot:lead>
    </x-ui.page-header>

    @if ($blocked->isEmpty())
        <x-ui.empty title="Kimseyi engellemedin" icon="ban" note="Bir profilde “Engelle” ile ekleyebilirsin.">Rahatsız olduğun biri olursa onu engelleyebilir ve ayrıca bildirebilirsin.</x-ui.empty>
    @else
        <ul class="overflow-hidden rounded-[var(--radius-card)] border border-rule bg-surface shadow-page">
            @foreach ($blocked as $person)
                <li class="flex items-center gap-3 px-5 py-3.5 [&+&]:border-t [&+&]:border-rule">
                    <x-ui.avatar :user="$person" :size="38" />
                    <span class="min-w-0 flex-1">
                        <span class="block truncate font-semibold">{{ $person->name }}</span>
                        <span class="block text-[13px] text-muted">{{ $person->pivot->created_at->diffForHumans() }} engellendi</span>
                    </span>
                    <form method="POST" action="{{ route('blocks.destroy', $person) }}">@csrf @method('DELETE')
                        <x-ui.button variant="secondary" size="sm">Engeli kaldır</x-ui.button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
</x-layouts.app>
