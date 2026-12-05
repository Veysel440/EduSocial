@props(['canAnnounce' => false])
{{-- Gönderi yazma alanı: çizgili kâğıt (imza 3) ve tür seçimi --}}
<form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data"
    x-data="{ type: '{{ old('type', 'note') }}', file: null, length: {{ mb_strlen((string) old('content')) }} }"
    class="margin-card p-5" x-bind:class="'margin-' + type">
    @csrf
    <div class="flex items-center gap-3">
        <x-ui.avatar :user="auth()->user()" :size="36" />
        <p class="font-display text-[19px] font-semibold text-ink">Bugün ne <span class="highlight">öğrendin?</span></p>
    </div>

    <fieldset class="mt-4 flex flex-wrap gap-1.5">
        <legend class="sr-only">Gönderi türü</legend>
        @foreach (\App\Enums\PostType::cases() as $t)
            @continue($t === \App\Enums\PostType::Announcement && ! $canAnnounce)
            <label class="cursor-pointer">
                <input type="radio" name="type" value="{{ $t->value }}" x-model="type" class="peer sr-only">
                <span class="inline-flex h-8 items-center gap-1.5 rounded-full border border-line px-3 text-[13px] font-semibold text-muted transition-colors peer-checked:border-transparent peer-checked:bg-ink peer-checked:text-canvas peer-focus-visible:ring-[3px] peer-focus-visible:ring-focus/40">
                    <x-ui.icon :name="$t->icon()" :size="14" /> {{ $t->label() }}
                </span>
            </label>
        @endforeach
    </fieldset>

    <label for="composer-content" class="sr-only">Gönderi metni</label>
    <textarea id="composer-content" name="content" rows="3" maxlength="2000" required
        x-on:input="length = $event.target.value.length"
        x-bind:placeholder="type === 'question' ? 'Sorunu açık ve tek cümleyle yaz…' : (type === 'announcement' ? 'Sınıfına ne duyurmak istiyorsun?' : 'Bir fikir, kaynak ya da öğrenme notu paylaş…')"
        placeholder="Bir fikir, kaynak ya da öğrenme notu paylaş…"
        class="ruled mt-3 block w-full resize-y border-0 bg-transparent px-0 py-2 text-[16px] text-ink placeholder:text-faint focus:ring-0 focus:outline-none">{{ old('content') }}</textarea>
    @error('content')<p class="text-[13px] font-medium text-danger" role="alert">{{ $message }}</p>@enderror
    @error('media')<p class="text-[13px] font-medium text-danger" role="alert">{{ $message }}</p>@enderror
    @error('type')<p class="text-[13px] font-medium text-danger" role="alert">{{ $message }}</p>@enderror

    <div class="mt-3 flex flex-wrap items-center justify-between gap-3 border-t border-rule pt-3">
        <label class="inline-flex cursor-pointer items-center gap-2 rounded-full px-2.5 py-1.5 text-[13.5px] font-semibold text-muted hover:bg-brand-soft hover:text-ink focus-within:ring-[3px] focus-within:ring-focus/40">
            <x-ui.icon name="image" :size="18" />
            <span x-text="file ? file : 'Görsel ekle'">Görsel ekle</span>
            <input type="file" name="media" accept="image/jpeg,image/png,image/webp" class="sr-only" x-on:change="file = $event.target.files[0]?.name ?? null">
        </label>
        <div class="flex items-center gap-3">
            <span class="text-[12.5px] tabular-nums" x-bind:class="length > 1800 ? 'text-danger' : 'text-faint'" x-text="length + ' / 2000'"></span>
            <x-ui.button icon="send">Paylaş</x-ui.button>
        </div>
    </div>
</form>
