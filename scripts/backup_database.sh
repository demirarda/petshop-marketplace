#!/usr/bin/env bash

set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"

DB_PATH="${APP_DB_PATH:-${ROOT_DIR}/storage/database/app.sqlite}"
BACKUP_DIR="${APP_BACKUP_DIR:-${ROOT_DIR}/storage/backups}"
RETENTION_DAYS="${APP_BACKUP_RETENTION_DAYS:-30}"

if [[ ! -f "${DB_PATH}" ]]; then
  echo "Veritabanı bulunamadı: ${DB_PATH}" >&2
  exit 1
fi

mkdir -p "${BACKUP_DIR}"

TIMESTAMP="$(date +%Y%m%d_%H%M%S)"
BACKUP_PATH="${BACKUP_DIR}/app_${TIMESTAMP}.sqlite"

sqlite3 "${DB_PATH}" ".backup '${BACKUP_PATH}'"

find "${BACKUP_DIR}" -type f -name "app_*.sqlite" -mtime +"${RETENTION_DAYS}" -delete || true

echo "Yedek oluşturuldu: ${BACKUP_PATH}"

