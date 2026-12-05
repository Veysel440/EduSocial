@props(['title' => null, 'wide' => false])
@php
    $me = auth()->user();
    $unread = $me->unreadNotifications()->count();
    $unreadMessages = \App\Models\Message::query()->where('receiver_id', $me->id)->where('read_status', false)->count();
@endphp
<!DOCTYPE html>
<html lang="tr">
<head>
    <x-layouts.head :title="$title" />
</head>
<body class="min-h-dvh">
    <a href="#icerik" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-md focus:bg-ink focus:px-3 focus:py-2 focus:text-canvas">İçeriğe geç</a>

    <div class="mx-auto flex max-w-[1180px] gap-8 px-4 lg:px-6">
        {{-- Sol sütun: defterin cildi --}}
        <aside class="sticky top-0 hidden h-dvh w-[232px] shrink-0 flex-col py-6 md:flex" aria-label="Ana gezinme">
            <a href="{{ route('feed') }}" class="mb-7 flex items-baseline gap-1 px-3">
                <span class="font-display text-[26px] leading-none font-bold tracking-tight text-brand dark:text-ink">EduSocial</span><span class="text-[26px] leading-none font-bold text-highlight" aria-hidden="true">.</span>
            </a>
            <nav class="flex flex-col gap-1">
                <x-layouts.nav-item :href="route('feed')" icon="home" :active="request()->routeIs('feed')">Akış</x-layouts.nav-item>
                <x-layouts.nav-item :href="route('explore')" icon="compass" :active="request()->routeIs('explore')">Keşfet</x-layouts.nav-item>
                <x-layouts.nav-item :href="route('notifications.index')" icon="bell" :active="request()->routeIs('notifications.*')" :badge="$unread ?: null">Bildirimler</x-layouts.nav-item>
                <x-layouts.nav-item :href="route('messages.index')" icon="mail" :active="request()->routeIs('messages.*')" :badge="$unreadMessages ?: null">Mesajlar</x-layouts.nav-item>
                <x-layouts.nav-item :href="route('bookmarks')" icon="notebook" :active="request()->routeIs('bookmarks')">Defterim</x-layouts.nav-item>
                @if ($me->hasAudienceRole(\App\Enums\AudienceRole::Student) || $me->hasAudienceRole(\App\Enums\AudienceRole::Parent))
                    <x-layouts.nav-item :href="route('family.index')" icon="users" :active="request()->routeIs('family.*')">Aile</x-layouts.nav-item>
                @endif
                <x-layouts.nav-item :href="route('profile.show', $me)" icon="user" :active="request()->routeIs('profile.*')">Profilim</x-layouts.nav-item>
                @can('access-admin')
                    <x-layouts.nav-item :href="route('admin.dashboard')" icon="shield" :active="request()->routeIs('admin.*')">Yönetim</x-layouts.nav-item>
                @endcan
            </nav>

            <div class="mt-auto space-y-3 border-t border-rule pt-4">
                <div class="flex items-center gap-2.5 px-2">
                    <x-ui.avatar :user="$me" :size="34" />
                    <div class="min-w-0 leading-tight">
                        <p class="truncate text-[14px] font-semibold">{{ $me->name }}</p>
                        <p class="truncate text-[12.5px] text-muted">{{ $me->primaryAudienceLabel() ?? 'Üye' }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-1 px-1">
                    <button type="button" x-data="theme" x-on:click="toggle()" class="inline-flex h-9 items-center gap-2 rounded-full px-3 text-[13px] font-semibold text-muted hover:bg-surface hover:text-ink"
                        x-bind:aria-label="dark ? 'Defter moduna geç' : 'Gece moduna geç'">
                        <template x-if="dark"><x-ui.icon name="sun" :size="17" /></template>
                        <template x-if="!dark"><x-ui.icon name="moon" :size="17" /></template>
                        <span x-text="dark ? 'Defter' : 'Gece'">Gece</span>
                    </button>
                    <form method="POST" action="{{ route('logout') }}" class="ml-auto">
                        @csrf
                        <button class="inline-flex h-9 items-center gap-1.5 rounded-full px-3 text-[13px] font-semibold text-muted hover:bg-surface hover:text-danger">
                            <x-ui.icon name="logout" :size="17" /> Çıkış
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <main id="icerik" class="min-w-0 flex-1 pt-6 pb-28 md:pt-9 {{ $wide ? '' : 'max-w-[680px]' }}">
            <x-ui.flash />
            {{ $slot }}
        </main>

        @isset($aside)
            <aside class="sticky top-0 hidden h-dvh w-[280px] shrink-0 overflow-y-auto py-9 xl:block" aria-label="Yan bilgiler">
                {{ $aside }}
            </aside>
        @endisset
    </div>

    {{-- Mobil alt gezinme --}}
    <nav class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-5 border-t border-rule bg-surface/95 backdrop-blur md:hidden" aria-label="Ana gezinme">
        @foreach ([['feed', 'home', 'Akış'], ['explore', 'compass', 'Keşfet'], ['notifications.index', 'bell', 'Bildirim'], ['messages.index', 'mail', 'Mesaj'], ['bookmarks', 'notebook', 'Defter']] as [$r, $i, $l])
            <a href="{{ route($r) }}" class="flex min-h-14 flex-col items-center justify-center gap-0.5 text-[11px] font-semibold {{ request()->routeIs($r) ? 'text-brand' : 'text-muted' }}" @if (request()->routeIs($r)) aria-current="page" @endif>
                <x-ui.icon :name="$i" :size="21" />{{ $l }}
            </a>
        @endforeach
    </nav>

    <x-layouts.report-dialog />
    <x-layouts.toaster />
</body>
</html>
