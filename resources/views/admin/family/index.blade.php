<x-layouts.app title="Aile bağları · Yönetim" :wide="true">
    <x-ui.page-header eyebrow="Yönetim · Çocuk güvenliği" title="Aile bağları">
        <x-slot:lead>Onay vermeden önce velinin gerçekten bu öğrencinin velisi olduğunu okul kayıtlarından doğrulayın. Onaylı bağ, öğrenci ile veli arasında bire bir mesajı açar.</x-slot:lead>
    </x-ui.page-header>
    @include('admin._nav')

    <section aria-labelledby="bekleyen">
        <h2 id="bekleyen" class="font-display mb-3 text-[21px] font-semibold">Onay bekleyenler <span class="text-muted tabular-nums">({{ $pending->count() }})</span></h2>
        @if ($pending->isEmpty())
            <p class="graph-paper rounded-[var(--radius-card)] border border-rule px-5 py-6 font-display text-[16px] text-muted italic">Bekleyen istek yok.</p>
        @else
            <ul class="overflow-hidden rounded-[var(--radius-card)] border border-rule bg-surface shadow-page">
                @foreach ($pending as $link)
                    <li class="flex flex-wrap items-center gap-x-4 gap-y-3 px-5 py-4 [&+&]:border-t [&+&]:border-rule">
                        <a href="{{ route('admin.users.edit', $link->guardian) }}" class="flex min-w-[13rem] flex-1 items-center gap-3 hover:text-brand">
                            <x-ui.avatar :user="$link->guardian" :size="38" />
                            <span class="min-w-0"><span class="block truncate font-semibold">{{ $link->guardian->name }}</span><span class="block text-[13px] text-muted">{{ $link->guardian->primaryAudienceLabel() ?? 'Üye' }} · {{ $link->relation->label() }}</span></span>
                        </a>
                        <a href="{{ route('admin.users.edit', $link->student) }}" class="flex min-w-[13rem] flex-1 items-center gap-3 hover:text-brand">
                            <x-ui.avatar :user="$link->student" :size="38" />
                            <span class="min-w-0"><span class="block truncate font-semibold">{{ $link->student->name }}</span><span class="block text-[13px] text-muted">{{ $link->student->class_or_department ?? 'Öğrenci' }} · {{ $link->created_at->diffForHumans() }}</span></span>
                        </a>
                        <span class="flex gap-2">
                            <form method="POST" action="{{ route('admin.family.approve', $link) }}">@csrf @method('PUT')
                                <x-ui.button size="sm" icon="check">Onayla</x-ui.button>
                            </form>
                            <form method="POST" action="{{ route('admin.family.destroy', $link) }}">@csrf @method('DELETE')
                                <x-ui.button size="sm" variant="danger-ghost">Reddet</x-ui.button>
                            </form>
                        </span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <section aria-labelledby="onayli" class="mt-10">
        <h2 id="onayli" class="font-display mb-3 text-[21px] font-semibold">Onaylı bağlar</h2>
        @if ($active->isEmpty())
            <p class="text-[14.5px] text-muted">Henüz onaylı bağ yok.</p>
        @else
            <div class="overflow-x-auto rounded-[var(--radius-card)] border border-rule bg-surface shadow-page">
                <table class="w-full text-left text-[14px]">
                    <thead class="border-b border-rule text-[12.5px] text-muted"><tr><th class="px-5 py-3 font-semibold">Veli</th><th class="px-5 py-3 font-semibold">Öğrenci</th><th class="px-5 py-3 font-semibold">Onay</th><th class="px-5 py-3"><span class="sr-only">İşlem</span></th></tr></thead>
                    <tbody>
                        @foreach ($active as $link)
                            <tr class="[&+&]:border-t [&+&]:border-rule">
                                <td class="px-5 py-3"><strong class="font-semibold">{{ $link->guardian->name }}</strong> <span class="text-muted">· {{ $link->relation->label() }}</span></td>
                                <td class="px-5 py-3">{{ $link->student->name }}</td>
                                <td class="px-5 py-3 text-muted">{{ $link->verified_at->translatedFormat('j M Y') }} · {{ $link->verifier?->name ?? 'silinmiş hesap' }}</td>
                                <td class="px-5 py-3 text-right">
                                    <form method="POST" action="{{ route('admin.family.destroy', $link) }}" x-data x-on:submit="if (! confirm('Bu aile bağı kaldırılsın mı?')) $event.preventDefault()">@csrf @method('DELETE')
                                        <x-ui.button size="sm" variant="danger-ghost">Kaldır</x-ui.button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</x-layouts.app>
