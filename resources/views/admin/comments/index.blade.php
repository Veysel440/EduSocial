<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yorum Yönetimi</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/admin/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/user-management.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
@include('admin.partials.sidebar')

<div class="admin-main">
    <header>
        <h1>Yorum Yönetimi</h1>
        <p>Yorumları görüntüleyebilir, düzenleyebilir veya silebilirsiniz.</p>
    </header>


    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table>
        <thead>
        <tr>
            <th>Post ID</th>
            <th>Kullanıcı ID</th>
            <th>Yorum</th>
            <th>İşlemler</th>
        </tr>
        </thead>
        <tbody>
        @foreach($comments as $comment)
            <tr>
                <td>{{ $comment->post_id }}</td>
                <td>{{ $comment->user_id }}</td>
                <td>{{ $comment->comment_text }}</td>
                <td class="action-buttons">
                    <a href="{{ route('admin.comments.edit', $comment->id) }}" class="edit"><i class="fas fa-edit"></i> Düzenle</a>
                    <form action="{{ route('admin.comments.delete', $comment->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Bu yorumu silmek istediğinizden emin misiniz?');">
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
