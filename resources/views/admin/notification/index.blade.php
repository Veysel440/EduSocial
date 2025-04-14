<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bildirim Yönetimi</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/admin/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/user-management.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<!-- Sol Menü -->
@include('admin.partials.sidebar')

<!-- Ana İçerik -->
<div class="admin-main">
    <header>
        <h1>Bildirim Yönetimi</h1>
        <p>Kullanıcı bildirimlerini görüntüleyebilir, düzenleyebilir veya silebilirsiniz.</p>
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
            <th>Bildirim Metni</th>
            <th>Okuma Durumu</th>
            <th>İşlemler</th>
        </tr>
        </thead>
        <tbody>
        @foreach($notifications as $notification)
            <tr>
                <td>{{ $notification->user_id }}</td>
                <td>{{ $notification->notification_text }}</td>
                <td>{{ $notification->read_status ? 'Okundu' : 'Okunmadı' }}</td>
                <td class="action-buttons">
                    <a href="{{ route('admin.notifications.edit', $notification->id) }}" class="edit"><i class="fas fa-edit"></i> Düzenle</a>
                    <form action="{{ route('admin.notifications.delete', $notification->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Bu bildirimi silmek istediğinizden emin misiniz?');">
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
