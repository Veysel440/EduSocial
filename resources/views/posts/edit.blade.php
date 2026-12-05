<x-layouts.app title="Gönderiyi düzenle">
    <x-ui.page-header eyebrow="Düzenleme" title="Gönderini düzelt" />
    <form method="POST" action="{{ route('posts.update', $post) }}" enctype="multipart/form-data" class="margin-card margin-{{ $post->type->tone() }} space-y-5 p-6">
        @csrf @method('PUT')
        <x-social.type-tag :type="$post->type" />
        <x-ui.field label="Metin" name="content">
            <x-ui.textarea name="content" :value="$post->content" rows="6" maxlength="2000" ruled required />
        </x-ui.field>
        @if ($url = $post->mediaUrl())
            <div class="flex items-center gap-4">
                <img src="{{ $url }}" alt="Mevcut görsel" class="h-20 w-28 rounded-lg object-cover ring-1 ring-rule">
                <label class="flex items-center gap-2 text-[14px] text-muted"><input type="checkbox" name="remove_media" value="1" class="h-4 w-4 accent-[var(--color-danger)]"> Görseli kaldır</label>
            </div>
        @endif
        <x-ui.field label="Yeni görsel" name="media" hint="JPG, PNG veya WebP; en çok 4 MB.">
            <x-ui.input name="media" type="file" accept="image/jpeg,image/png,image/webp" class="h-auto py-2" />
        </x-ui.field>
        <div class="flex justify-end gap-2 border-t border-rule pt-4">
            <x-ui.button variant="ghost" :href="route('posts.show', $post)">Vazgeç</x-ui.button>
            <x-ui.button icon="check">Kaydet</x-ui.button>
        </div>
    </form>
</x-layouts.app>
