# php.ini'yi değiştirmeden SQLite ve GD eklentilerini yükleyerek PHP çalıştırır.
# Kullanım: .\php.ps1 artisan migrate   |   .\php.ps1 vendor/bin/phpunit   |   .\php.ps1 serve [port]
# Kalıcı çözüm: C:\Program Files\PHP\php.ini içinde extension=pdo_sqlite, sqlite3, gd satırlarını aç.
$ext = @('-d', 'extension=pdo_sqlite', '-d', 'extension=sqlite3', '-d', 'extension=gd')

if ($args.Count -ge 1 -and $args[0] -eq 'serve') {
    $port = if ($args.Count -ge 2) { $args[1] } else { '8000' }
    Write-Host "EduSocial: http://127.0.0.1:$port"
    # artisan serve alt sürece -d bayraklarını aktarmaz; yerleşik sunucu doğrudan public/ içinden çalışır
    Push-Location (Join-Path $PSScriptRoot 'public')
    try {
        & php @ext -S "127.0.0.1:$port" ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
    } finally {
        Pop-Location
    }
    exit $LASTEXITCODE
}

& php @ext @args
exit $LASTEXITCODE
