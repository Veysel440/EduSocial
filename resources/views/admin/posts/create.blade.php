!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Gönderi Ekle</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/admin/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/user-edit.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
@include('admin.partials.sidebar')

<div class="admin-main">
    <header>
        <h1>Yeni Gönderi Ekle</h1>
    </header>

    <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="content">İçerik:</label>
        <textarea id="content" name="content" rows="4" required>{{ old('content') }}</textarea>

        <label for="media">Medya Yolu (Fotoğraf Seç):</label>
        <input type="file" id="media_path" name="media_path" accept="image/*,video/*">

        <button type="submit">Gönderiyi Ekle</button>
    </form>
</div>
</body>
</html>
