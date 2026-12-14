# Instala a NovaLens Store numa pasta irmã "novalens-laravel".
# Por omissão usa MySQL (XAMPP/WAMP/Laragon: utilizador root sem palavra-passe).
#   powershell -ExecutionPolicy Bypass -File .\INSTALAR-WINDOWS.ps1
#   powershell -ExecutionPolicy Bypass -File .\INSTALAR-WINDOWS.ps1 -DbUser novalens -PedirPassword
#   powershell -ExecutionPolicy Bypass -File .\INSTALAR-WINDOWS.ps1 -BaseDados sqlite
param(
    [ValidateSet('mysql', 'sqlite')][string]$BaseDados = 'mysql',
    [string]$DbHost = '127.0.0.1',
    [int]$DbPort = 3306,
    [string]$DbName = 'novalens',
    [string]$DbUser = 'root',
    [switch]$PedirPassword
)
$ErrorActionPreference = 'Stop'
if (-not (Get-Command composer -ErrorAction SilentlyContinue)) { throw 'Instala PHP e Composer primeiro.' }
$origin = $PSScriptRoot
$parent = Split-Path -Parent $origin
$target = Join-Path $parent 'novalens-laravel'
if (Test-Path $target) { throw 'A pasta novalens-laravel ja existe. Para atualizar usa ATUALIZAR-LOJA.ps1.' }
$dbPassword = ''
if ($BaseDados -eq 'mysql' -and $PedirPassword) {
    $secure = Read-Host "Palavra-passe do MySQL para $DbUser" -AsSecureString
    $dbPassword = [Runtime.InteropServices.Marshal]::PtrToStringAuto([Runtime.InteropServices.Marshal]::SecureStringToBSTR($secure))
}
composer create-project laravel/laravel $target '^12.0'
if ($LASTEXITCODE -ne 0) { throw 'Falhou a instalacao do Laravel.' }
Get-ChildItem -Force $origin | Where-Object { $_.Name -notin @('INSTALAR-WINDOWS.ps1','README.md','.git','.env.example') } | ForEach-Object { Copy-Item $_.FullName -Destination $target -Recurse -Force }
& (Join-Path $origin 'CORRIGIR-PHP85.ps1')
Set-Location $target
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
if ($BaseDados -eq 'mysql') {
    php database/mysql/configurar-mysql.php "--host=$DbHost" "--port=$DbPort" "--database=$DbName" "--user=$DbUser" "--password=$dbPassword"
    if ($LASTEXITCODE -ne 0) { throw 'Nao foi possivel configurar o MySQL. Ve a mensagem acima.' }
} else {
    New-Item -ItemType File -Force -Path database/database.sqlite | Out-Null
}
php artisan config:clear
php artisan migrate --seed --force
if ($LASTEXITCODE -ne 0) { throw 'Erro ao criar as tabelas.' }
Write-Host "Pronto! Base de dados: $BaseDados. Executa: cd novalens-laravel; php artisan serve"
