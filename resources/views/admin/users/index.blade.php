<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Yönetimi</title>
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
        <h1>Kullanıcı Yönetimi</h1>
        <p>Kullanıcı bilgilerini görüntüleyebilir, düzenleyebilir veya silebilirsiniz.</p>
    </header>

    <!-- Yeni Kullanıcı Ekle Butonu -->
    <div class="add-user-btn">
        <a href="{{ route('admin.users.create') }}" class="button"><i class="fas fa-plus"></i> Yeni Kullanıcı Ekle</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table>
        <thead>
        <tr>
            <th>Profil Resmi</th>
            <th>İsim</th>
            <th>Email</th>
            <th>Kullanıcı Türü</th>
            <th>Hakkında</th>
            <th>Sınıf / Bölüm</th>
            <th>İşlemler</th>
        </tr>
        </thead>
        <tbody>
        @foreach($users as $user)
            <tr>
                <td><img src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : asset('images/default-profile.png') }}" alt="Profil Resmi"></td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->user_type }}</td>
                <td>{{ $user->about }}</td>
                <td>{{ $user->class_or_department }}</td>
                <td class="action-buttons">
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="edit"><i class="fas fa-edit"></i> Düzenle</a>
                    <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Bu kullanıcıyı silmek istediğinizden emin misiniz?');">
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
