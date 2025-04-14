<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gönderi Düzenle</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/admin/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/user-edit.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
@include('admin.partials.sidebar')

<div class="admin-main">
    <header>
        <h1>Gönderi Düzenle</h1>
    </header>

    <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- İçerik Alanı -->
        <label for="content">İçerik:</label>
        <textarea id="content" name="content" rows="4" required>{{ old('content', $post->content) }}</textarea>

        <!-- Medya Yolu Alanı (Fotoğraf Yükleme) -->
        <label for="media">Medya Yolu (Fotoğraf Seç):</label>
        <input type="file" id="media" name="media" accept="image/*,video/*">

        @if($post->content_media_path)
            <div>
                <label>Mevcut Medya:</label>
                <img src="{{ asset('storage/' . $post->content_media_path) }}" alt="Mevcut Medya" style="max-width: 100px; max-height: 100px;">
            </div>
        @endif

        <button type="submit">Gönderiyi Güncelle</button>
    </form>
</div>
</body>
</html>
