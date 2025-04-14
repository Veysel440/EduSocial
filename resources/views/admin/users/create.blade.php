<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Ekleme</title>
    <link rel="stylesheet" href="{{ asset('css/admin/user-edit.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<!-- Sol Menü -->
@include('admin.partials.sidebar')

<!-- Ana İçerik -->
<div class="admin-main">
    <header>
        <h1>Kullanıcı Ekleme</h1>
    </header>

    <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="name">İsim:</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>

        <label for="user_type">Kullanıcı Türü:</label>
        <input type="text" id="user_type" name="user_type" value="{{ old('user_type') }}" required>

        <label for="about">Hakkında:</label>
        <textarea id="about" name="about">{{ old('about') }}</textarea>

        <label for="class_or_department">Sınıf / Bölüm:</label>
        <input type="text" id="class_or_department" name="class_or_department" value="{{ old('class_or_department') }}">

        <label for="profile_picture">Profil Resmi:</label>
        <input type="file" id="profile_picture" name="profile_picture">

        <!-- Şifre Alanı -->
        <label for="password">Şifre:</label>
        <input type="password" id="password" name="password" value="{{ old('password') }}" required>

        @if ($errors->has('password'))
            <div class="alert alert-danger">
                <strong>{{ $errors->first('password') }}</strong>
            </div>
        @endif

        <button type="submit">Ekle</button>
    </form>
</div>

</body>
</html>
