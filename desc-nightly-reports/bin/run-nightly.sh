#!/usr/bin/env bash
set -euo pipefail

: "${DB_HOST:=sis-mysql}"
: "${DB_NAME:=desc_sis}"
: "${DB_USER:=desc_app}"
: "${REPORT_DIR:=/var/reports}"

START_TS="$(date -u +%Y-%m-%dT%H:%M:%SZ)"
echo "[${START_TS}] Starting DESC nightly reporting job (DB_HOST=${DB_HOST}, REPORT_DIR=${REPORT_DIR})"

python3 /opt/desc-reports/src/generate_report.py

END_TS="$(date -u +%Y-%m-%dT%H:%M:%SZ)"
echo "[${END_TS}] Nightly reporting job completed."
