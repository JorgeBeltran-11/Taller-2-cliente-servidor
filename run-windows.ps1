# run-windows.ps1 - Nodo SERVIDOR en Windows (equivalente a run.sh)
# Muestra la IP LAN (NODO SERVIDOR) y arranca el servidor PHP en 0.0.0.0:8000.
# El NODO CLIENTE es el navegador: http://localhost:8000 o http://<IP LAN>:8000
# (tambien sirve desde el celular en la misma red WiFi).
#
# Uso:  .\run-windows.ps1            (puerto 8000)
#       .\run-windows.ps1 8080       (otro puerto)
param([int]$Port = 8000)

$ErrorActionPreference = 'Stop'
$root = $PSScriptRoot

# Buscar PHP: PATH, XAMPP o WAMP
$php = (Get-Command php -ErrorAction SilentlyContinue).Source
if (-not $php) {
    foreach ($candidate in @('C:\xampp\php\php.exe', 'C:\wamp64\bin\php\php8.3.0\php.exe')) {
        if (Test-Path $candidate) { $php = $candidate; break }
    }
}
if (-not $php) {
    Write-Host "ERROR: no se encontro php.exe. Instala PHP/XAMPP o usa Docker:" -ForegroundColor Red
    Write-Host "  docker compose up -d db servidor"
    exit 1
}
Write-Host "PHP: $php"
& $php -m | Select-String -Pattern 'pdo_pgsql' | Out-Null
if ($LASTEXITCODE -ne 0) { Write-Host "Advertencia: extension pdo_pgsql no visible en php -m" -ForegroundColor Yellow }

$lanIp = (Get-NetIPAddress -AddressFamily IPv4 |
    Where-Object { $_.IPAddress -notlike '127.*' -and $_.IPAddress -notlike '169.254.*' -and $_.PrefixOrigin -ne 'WellKnown' } |
    Select-Object -First 1).IPAddress
if (-not $lanIp) { $lanIp = '<tu-IP-LAN>' }

Write-Host ""
Write-Host "=== NODO SERVIDOR (este equipo) ===" -ForegroundColor Green
Write-Host "  IP LAN del servidor : $lanIp"
Write-Host "  URL en este equipo  : http://localhost:$Port/index.php?controller=member&action=index"
Write-Host "=== NODO CLIENTE (navegador / celular en la misma red) ==="
Write-Host "  URL por red         : http://${lanIp}:$Port/index.php?controller=member&action=index"
Write-Host ""
Write-Host "Modulos del Taller #2:"
Write-Host "  Servicios   : http://${lanIp}:$Port/index.php?controller=service&action=index"
Write-Host "  Casilleros  : http://${lanIp}:$Port/index.php?controller=locker&action=index"
Write-Host "  Rutinas     : http://${lanIp}:$Port/index.php?controller=routine&action=index"
Write-Host "  Alimentacion: http://${lanIp}:$Port/index.php?controller=mealplan&action=index"
Write-Host "  Accesos     : http://${lanIp}:$Port/index.php?controller=access&action=index"
Write-Host "  Productos   : http://${lanIp}:$Port/index.php?controller=product&action=index"
Write-Host ""
Write-Host "Si Windows pregunta por el firewall, permite el acceso a php.exe en red privada."
Write-Host "Ctrl+C para detener el servidor."
Write-Host ""

Set-Location (Join-Path $root 'public')
& $php -S "0.0.0.0:$Port"
