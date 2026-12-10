$ErrorActionPreference = "Stop"
$repoRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
Set-Location $repoRoot

$composeFile = Join-Path $repoRoot "compose.local.yml"
$envFile = Join-Path $repoRoot ".env"
$templateFile = Join-Path $repoRoot ".env.local.example"

if (-not (Get-Command docker -ErrorAction SilentlyContinue)) {
    throw "Docker no está instalado. Instala Docker Desktop, ábrelo y vuelve a ejecutar este archivo."
}

docker compose version | Out-Null
if ($LASTEXITCODE -ne 0) {
    throw "Docker Compose v2 no está disponible. Actualiza o inicia Docker Desktop."
}

if (-not (Test-Path $envFile)) {
    Copy-Item $templateFile $envFile
    Write-Host "Se creó .env a partir de .env.local.example."
    Write-Host "Abre .env, reemplaza ambas contraseñas por valores largos y diferentes, guarda el archivo y vuelve a ejecutar este script."
    Start-Process notepad.exe -ArgumentList $envFile
    exit 2
}

$envContent = Get-Content -Raw $envFile
if ($envContent -match "REPLACE_WITH_") {
    throw "Primero reemplaza las contraseñas de ejemplo en .env. No se inició ningún contenedor."
}
if ($envContent -notmatch "(?m)^POSTGRES_PASSWORD=.{16,}$") {
    throw "POSTGRES_PASSWORD debe tener al menos 16 caracteres y no puede estar vacío."
}
if ($envContent -notmatch "(?m)^MOODLE_ADMIN_PASSWORD=.{16,}$") {
    throw "MOODLE_ADMIN_PASSWORD debe tener al menos 16 caracteres y no puede estar vacío."
}
if ($envContent -match "(?m)^POSTGRES_PASSWORD=(.+)$" -and $Matches[1] -eq ($envContent -replace '(?s).*?^MOODLE_ADMIN_PASSWORD=([^\r\n]*).*$','$1')) {
    throw "La contraseña de PostgreSQL y la contraseña del administrador deben ser diferentes."
}
if ($envContent -notmatch "(?m)^MOODLE_BIND_IP=127\.0\.0\.1\s*$") {
    throw "Para la primera instalación, MOODLE_BIND_IP debe permanecer en 127.0.0.1. No expongas el campus a Internet todavía."
}

New-Item -ItemType Directory -Force -Path (Join-Path $repoRoot "backups") | Out-Null

docker compose -f $composeFile --env-file $envFile config --quiet
if ($LASTEXITCODE -ne 0) {
    throw "La configuración de Docker Compose no es válida. Revisa .env y compose.local.yml."
}

docker compose -f $composeFile --env-file $envFile up -d --build
if ($LASTEXITCODE -ne 0) {
    throw "Docker Compose no pudo iniciar los servicios. No elimines los volúmenes; revisa los registros."
}

docker compose -f $composeFile --env-file $envFile ps
Write-Host ""
Write-Host "La instalación local está iniciándose en http://localhost:8080"
Write-Host "Comprueba el primer arranque con: docker compose -f compose.local.yml --env-file .env logs -f moodle"
Write-Host "No cambies MOODLE_BIND_IP ni abras puertos del router antes de configurar HTTPS y el cortafuegos."
