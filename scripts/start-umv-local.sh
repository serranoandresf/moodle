#!/usr/bin/env bash
# Validate private settings and start the isolated local UMV stack on Ubuntu Server.
set -euo pipefail

repo_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
env_file="$repo_root/.env"
template="$repo_root/.env.local.example"
compose_file="$repo_root/compose.local.yml"

if ! command -v docker >/dev/null 2>&1; then
  echo "Docker Engine no está instalado. Ejecuta scripts/install-docker-engine-ubuntu.sh primero." >&2
  exit 1
fi
if ! sudo docker info >/dev/null 2>&1; then
  echo "Docker Engine no está activo o sudo no pudo acceder al servicio." >&2
  exit 1
fi
sudo docker compose version >/dev/null

if [[ ! -f "$env_file" ]]; then
  cp "$template" "$env_file"
  chmod 600 "$env_file"
  echo "Se creó .env con valores de ejemplo."
  echo "Edita .env, reemplaza ambas contraseñas por valores largos y distintos y vuelve a ejecutar este script."
  exit 2
fi

if grep -q 'REPLACE_WITH_' "$env_file"; then
  echo "Reemplaza las contraseñas de ejemplo en .env antes de iniciar. No se inició ningún contenedor." >&2
  exit 1
fi

read_env_value() {
  local key="$1"
  sed -n "s/^${key}=//p" "$env_file" | tail -n 1
}

pgpass="$(read_env_value POSTGRES_PASSWORD)"
adminpass="$(read_env_value MOODLE_ADMIN_PASSWORD)"
bindip="$(read_env_value MOODLE_BIND_IP)"

if [[ ! "$pgpass" =~ ^[A-Za-z0-9._-]{16,}$ || ! "$adminpass" =~ ^[A-Za-z0-9._-]{16,}$ ]]; then
  echo "Cada contraseña debe tener al menos 16 caracteres (letras, números, punto, guion o guion bajo)." >&2
  exit 1
fi
if [[ "$pgpass" == "$adminpass" ]]; then
  echo "Las contraseñas de PostgreSQL y del administrador deben ser diferentes." >&2
  exit 1
fi
if [[ "$bindip" != "127.0.0.1" ]]; then
  echo "Para la primera prueba MOODLE_BIND_IP debe permanecer en 127.0.0.1." >&2
  exit 1
fi

mkdir -p "$repo_root/backups"
chmod 700 "$repo_root/backups"

cd "$repo_root"
sudo docker compose -f "$compose_file" --env-file "$env_file" config --quiet
sudo docker compose -f "$compose_file" --env-file "$env_file" up -d --build
sudo docker compose -f "$compose_file" --env-file "$env_file" ps

echo
echo "UMV está iniciando localmente en http://localhost:8080"
echo "Consulta los registros con: sudo docker compose -f compose.local.yml --env-file .env logs -f moodle"
echo "No abras puertos del router ni cambies MOODLE_BIND_IP antes de configurar HTTPS y el cortafuegos."
