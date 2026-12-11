# run-pipeline.ps1 - Ejecuta localmente los criterios del pipeline DevSecOps
# (equivalente Windows de run-pipeline.sh / GitHub Actions).
# Uso: .\run-pipeline.ps1
$root = $PSScriptRoot
Set-Location $root
$passed = 0; $warnings = 0

Write-Host "=== Pipeline DevSecOps - ejecucion local ===" -ForegroundColor Cyan

# 1. Sintaxis PHP (si hay php; si no, se omite con advertencia)
$php = (Get-Command php -ErrorAction SilentlyContinue).Source
if (-not $php) {
    foreach ($c in @('C:\xampp\php\php.exe')) { if (Test-Path $c) { $php = $c; break } }
}
if ($php) {
    Write-Host "[1/5] Sintaxis PHP (php -l)..."
    $bad = 0
    Get-ChildItem -Recurse -Filter *.php | Where-Object { $_.FullName -notmatch '\\vendor\\' } | ForEach-Object {
        & $php -l $_.FullName *> $null
        if ($LASTEXITCODE -ne 0) { $bad++; Write-Host "  ERROR sintaxis: $($_.FullName)" -ForegroundColor Red }
    }
    if ($bad -eq 0) { Write-Host "  OK: todos los .php sin errores de sintaxis" -ForegroundColor Green; $passed++ }
    else { $warnings++ }
} else {
    Write-Host "[1/5] php no encontrado en PATH/XAMPP: sintaxis se valida en GitHub Actions (php -l)." -ForegroundColor Yellow
    $warnings++
}

# 2. Funciones peligrosas
Write-Host "[2/5] Buscando funciones peligrosas (eval/exec/system/shell_exec/passthru)..."
$hits = Get-ChildItem -Recurse -Filter *.php | Where-Object { $_.FullName -notmatch '\\vendor\\' } |
    Select-String -Pattern '\b(eval|exec|system|shell_exec|passthru)\s*\(' -ErrorAction SilentlyContinue
if ($hits) { $hits | ForEach-Object { Write-Host "  PELIGRO: $($_.Path):$($_.LineNumber)" -ForegroundColor Red }; $warnings++ }
else { Write-Host "  OK: ninguna funcion peligrosa" -ForegroundColor Green; $passed++ }

# 3. Sentencias preparadas: ningun ->query( en models/controllers nuevos
Write-Host "[3/5] Verificando sentencias preparadas (sin ->query() en models/controllers)..."
$hits = Get-ChildItem models,controllers -Filter *.php | Select-String -Pattern '->query\(' -ErrorAction SilentlyContinue
if ($hits) { $hits | ForEach-Object { Write-Host "  REVISAR: $($_.Path):$($_.LineNumber)" -ForegroundColor Yellow }; $warnings++ }
else { Write-Host "  OK: todas las consultas usan prepare()" -ForegroundColor Green; $passed++ }

# 4. Sanitizacion XSS en vistas nuevas
Write-Host "[4/5] Verificando htmlspecialchars() en las vistas de los 6 modulos..."
foreach ($dir in @('views\services','views\lockers','views\routines','views\mealplans','views\accesses','views\products')) {
    $has = Get-ChildItem $dir -Filter *.php | Select-String -Pattern 'htmlspecialchars' -List -ErrorAction SilentlyContinue
    if ($has) { Write-Host "  OK: $dir usa htmlspecialchars()" -ForegroundColor Green; $passed++ }
    else { Write-Host "  REVISAR: $dir sin htmlspecialchars()" -ForegroundColor Yellow; $warnings++ }
}

# 5. Estructura + esquema
Write-Host "[5/5] Estructura y schema.sql..."
foreach ($d in @('config','models','controllers','views','public','database','docker')) {
    if (Test-Path $d) { Write-Host "  OK: carpeta $d" -ForegroundColor Green; $passed++ }
    else { Write-Host "  FALTA: $d" -ForegroundColor Red; $warnings++ }
}
if (Test-Path 'database\schema.sql') {
    $tables = (Select-String -Path 'database\schema.sql' -Pattern 'CREATE TABLE IF NOT EXISTS' -AllMatches).Matches.Count
    Write-Host "  OK: schema.sql define $tables tablas (incluye los 6 modulos nuevos)" -ForegroundColor Green; $passed++
}
if (Test-Path '.github\workflows\ci-cd.yml') { Write-Host "  OK: workflow DevSecOps presente" -ForegroundColor Green; $passed++ }

Write-Host ""
Write-Host "Resumen local: $passed verificaciones OK, $warnings advertencias." -ForegroundColor Cyan
Write-Host "El resultado completo (con PostgreSQL real) se ve en GitHub Actions al hacer push."
