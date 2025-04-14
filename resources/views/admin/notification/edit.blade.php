<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bildirim Düzenle</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/admin/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/user-edit.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<!-- Sol Menü -->
@include('admin.partials.sidebar')

<!-- Ana İçerik -->
<div class="admin-main">
    <header>
        <h1>Bildirim Düzenle</h1>
        <p>Bu sayfadan bildirimi düzenleyebilirsiniz.</p>
    </header>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.notifications.update', $notification->id) }}" method="POST">
        @csrf
        @method('POST')

        <div class="form-group">
            <label for="notification_text">Bildirim Metni:</label>
            <textarea name="notification_text" id="notification_text" class="form-control" required>{{ old('notification_text', $notification->notification_text) }}</textarea>
        </div>

        <div class="form-group">
            <label for="read_status">Okuma Durumu:</label>
            <select name="read_status" id="read_status" class="form-control" required>
                <option value="1" {{ $notification->read_status ? 'selected' : '' }}>Okundu</option>
                <option value="0" {{ !$notification->read_status ? 'selected' : '' }}>Okunmadı</option>
            </select>
        </div>

        <div class="form-buttons">
            <button type="submit" class="button button-primary"><i class="fas fa-save"></i> Kaydet</button>
            <a href="{{ route('admin.notifications.index') }}" class="button button-secondary"><i class="fas fa-arrow-left"></i> Geri</a>
        </div>
    </form>
</div>
</body>
</html>
