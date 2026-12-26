#!/usr/bin/env bash
# Install the open-source Docker Engine and Compose plugin on Ubuntu Server.
# This deliberately installs Docker Engine directly; it does not install Docker Desktop.
set -euo pipefail

if [[ ! -r /etc/os-release ]]; then
  echo "No se pudo identificar el sistema operativo." >&2
  exit 1
fi
. /etc/os-release

if [[ "${ID:-}" != "ubuntu" ]]; then
  echo "Este instalador está preparado únicamente para Ubuntu. Sistema detectado: ${PRETTY_NAME:-desconocido}" >&2
  exit 1
fi

if [[ "${VERSION_ID:-}" != "24.04" && "${VERSION_ID:-}" != "22.04" ]]; then
  echo "Usa Ubuntu Server 24.04 LTS o 22.04 LTS para esta instalación. Detectado: ${VERSION_ID:-desconocido}" >&2
  exit 1
fi

if [[ "$EUID" -eq 0 ]]; then
  SUDO=()
else
  SUDO=(sudo)
fi

arch="$(dpkg --print-architecture)"
case "$arch" in
  amd64|arm64|armhf|s390x|ppc64el) ;;
  *)
    echo "Arquitectura no contemplada por este instalador: $arch" >&2
    exit 1
    ;;
esac

echo "Instalando Docker Engine y Docker Compose desde el repositorio oficial para Ubuntu..."
"${SUDO[@]}" apt-get update
"${SUDO[@]}" apt-get install -y ca-certificates curl
"${SUDO[@]}" install -m 0755 -d /etc/apt/keyrings
"${SUDO[@]}" curl -fsSL https://download.docker.com/linux/ubuntu/gpg -o /etc/apt/keyrings/docker.asc
"${SUDO[@]}" chmod a+r /etc/apt/keyrings/docker.asc

"${SUDO[@]}" tee /etc/apt/sources.list.d/docker.sources >/dev/null <<EOF
Types: deb
URIs: https://download.docker.com/linux/ubuntu
Suites: ${VERSION_CODENAME}
Components: stable
Architectures: $arch
Signed-By: /etc/apt/keyrings/docker.asc
EOF

"${SUDO[@]}" apt-get update
"${SUDO[@]}" apt-get install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
"${SUDO[@]}" systemctl enable --now docker

echo "Verificando Docker Engine..."
"${SUDO[@]}" docker run --rm hello-world
"${SUDO[@]}" docker compose version
echo "Docker Engine y Docker Compose quedaron instalados. Los comandos del campus se ejecutan con sudo docker compose."
