#!/usr/bin/env bash
set -euo pipefail
umask 077
export PGHOST="${PGHOST:-127.0.0.1}" PGPORT="${PGPORT:-5433}" PGDATABASE="${PGDATABASE:-equipment_accounting}" PGUSER="${PGUSER:-equipment_app}"
root="${BACKUP_DIR:-/backup}"
kind="${1:-daily}"
case "$kind" in daily|weekly|manual) ;; *) exit 2;; esac
mkdir -p "$root"; root=$(cd "$root" && pwd)
app=$(cd "$(dirname "$0")/.." && pwd)
tmp=$(mktemp -d "$root/.new.XXXXXXXX")
trap 'rm -rf -- "$tmp"' EXIT
pg_dump -w -Fc --no-owner --no-acl -f "$tmp/db.dump" "$PGDATABASE"
pg_restore --list "$tmp/db.dump" > "$tmp/toc.txt"
tar -C "$app" -czf "$tmp/config.tar.gz" config.php
(cd "$tmp" && sha256sum db.dump config.tar.gz > SHA256SUMS && sha256sum -c SHA256SUMS)
dest="$root/sut-$kind-$(date +%Y%m%d-%H%M%S)-$$"
mv "$tmp" "$dest"
echo "Создано: $dest"
if [[ $kind != manual ]];then
  days=14; [[ $kind != weekly ]] || days=56
  find "$root" -mindepth 1 -maxdepth 1 -type d -name "sut-$kind-20??????-??????-*" -mtime +$((days-1)) -exec rm -rf -- {} +
fi
