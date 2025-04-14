<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gönderi Yönetimi</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/admin/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/user-management.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .media-path {
            max-width: 300px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
</head>
<body>
@include('admin.partials.sidebar')

<div class="admin-main">
    <header>
        <h1>Gönderi Yönetimi</h1>
        <p>Gönderileri görüntüleyebilir, düzenleyebilir veya silebilirsiniz.</p>
    </header>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table>
        <thead>
        <tr>
            <th>Kullanıcı ID</th>
            <th>İçerik</th>
            <th>Medya Yolu</th>
            <th>İşlemler</th>
        </tr>
        </thead>
        <tbody>
        @foreach($posts as $post)
            <tr>
                <td>{{ $post->user_id }}</td>
                <td>{{ $post->content }}</td>
                <td class="media-path">{{ $post->media_path }}</td>
                <td class="action-buttons">
                    <a href="{{ route('admin.posts.edit', $post->id) }}" class="edit"><i class="fas fa-edit"></i> Düzenle</a>
                    <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Bu gönderiyi silmek istediğinizden emin misiniz?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete"><i class="fas fa-trash-alt"></i> Sil</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
