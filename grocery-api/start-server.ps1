# Start Laravel Development Server with PHP 8.2+

$php82Path = "D:\laragon\bin\php\php-8.2.28-nts-Win32-vs16-x64\php.exe"
$php83Path = "D:\laragon\bin\php\php-8.3.26-Win32-vs16-x64\php.exe"

if (Test-Path $php82Path) {
    $phpExe = $php82Path
} elseif (Test-Path $php83Path) {
    $phpExe = $php83Path
} else {
    Write-Host "ERROR: PHP 8.2+ not found!" -ForegroundColor Red
    exit 1
}

Write-Host "Starting Laravel development server..." -ForegroundColor Green
Write-Host "Server will be available at: http://localhost:8000" -ForegroundColor Cyan
Write-Host ""

& $phpExe artisan serve
