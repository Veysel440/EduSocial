<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Düzenleme</title>
    <link rel="stylesheet" href="{{ asset('css/admin/user-edit.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<!-- Sol Menü -->
@include('admin.partials.sidebar')

<!-- Ana İçerik -->
<div class="admin-main">
    <header>
        <h1>Kullanıcı Düzenleme</h1>
    </header>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">İsim:</label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>

        <label for="user_type">Kullanıcı Türü:</label>
        <input type="text" id="user_type" name="user_type" value="{{ old('user_type', $user->user_type) }}" required>

        <label for="about">Hakkında:</label>
        <textarea id="about" name="about">{{ old('about', $user->about) }}</textarea>

        <label for="class_or_department">Sınıf / Bölüm:</label>
        <input type="text" id="class_or_department" name="class_or_department" value="{{ old('class_or_department', $user->class_or_department) }}">

        <button type="submit">Güncelle</button>
    </form>
</div>

</body>
</html>
