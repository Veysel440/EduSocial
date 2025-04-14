<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Okul Sosyal Platformu') }}</title>

    <!-- Sadece login.css dosyasını dahil ediyoruz -->
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
</head>
<body>
<div class="container">
    @yield('content')
</div>
</body>
</html>
