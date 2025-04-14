<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Paneli</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/admin/admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
@include('admin.partials.sidebar')

<div class="admin-main">
    <header>
        <h1>Hoşgeldiniz, Admin!</h1>
        <p>Platformu buradan yönetebilirsiniz.</p>
    </header>

    <div class="logout-btn">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-icon">
                <i class="fas fa-sign-out-alt"></i>
            </button>
        </form>
    </div>

    <section class="admin-cards">
        <div class="card">
            <i class="fas fa-users"></i>
            <h3>Kullanıcı Yönetimi</h3>
            <p>Toplam Kullanıcı: 1200</p>
        </div>

        <div class="card">
            <i class="fas fa-file-alt"></i>
            <h3>Gönderi Yönetimi</h3>
            <p>Toplam Gönderi: 5600</p>
        </div>

        <div class="card">
            <i class="fas fa-bell"></i>
            <h3>Bildirimler</h3>
            <p>Yeni Bildirim: 12</p>
        </div>

        <div class="card">
            <i class="fas fa-chart-bar"></i>
            <h3>İstatistikler</h3>
            <p>Aktif Kullanıcı: 860</p>
        </div>
    </section>
</div>
</body>
</html>
