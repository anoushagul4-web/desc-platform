import csv
import datetime
import json
import logging
import os
import sys
from pathlib import Path

import pymysql

logging.basicConfig(
    level=logging.INFO,
    format="%(asctime)s [%(levelname)s] %(message)s",
    stream=sys.stdout,
)
log = logging.getLogger("desc-nightly-reports")


def fetch_enrollment_summary() -> list[dict]:
    conn = pymysql.connect(
        host=os.getenv("DB_HOST", "sis-mysql"),
        port=int(os.getenv("DB_PORT", "3306")),
        user=os.getenv("DB_USER", "desc_app"),
        password=os.getenv("DB_PASS", ""),
        database=os.getenv("DB_NAME", "desc_sis"),
        cursorclass=pymysql.cursors.DictCursor,
        connect_timeout=5,
        ssl={"check_hostname": False} if os.getenv("DB_SSL") == "true" else None,
    )
    try:
        with conn.cursor() as cur:
            cur.execute(
                """
                SELECT track, batch, status, COUNT(*) AS trainee_count
                FROM trainees
                GROUP BY track, batch, status
                ORDER BY track ASC, batch ASC, status ASC
                """
            )
            return list(cur.fetchall())
    finally:
        conn.close()


def write_reports(rows: list[dict], report_dir: Path, run_date: str) -> tuple[Path, Path]:
    report_dir.mkdir(parents=True, exist_ok=True)
    json_path = report_dir / f"desc_enrollment_{run_date}.json"
    csv_path = report_dir / f"desc_enrollment_{run_date}.csv"

    payload = {
        "institution": "DESC Shankar, Mardan",
        "generated_at_utc": datetime.datetime.now(datetime.timezone.utc).isoformat(),
        "total_trainees": sum(r["trainee_count"] for r in rows),
        "summary": rows,
    }
    json_path.write_text(json.dumps(payload, indent=2) + "\n", encoding="utf-8")

    with csv_path.open("w", newline="", encoding="utf-8") as fh:
        writer = csv.DictWriter(fh, fieldnames=["track", "batch", "status", "trainee_count"])
        writer.writeheader()
        writer.writerows(rows)

    return json_path, csv_path


def upload_to_s3(files: tuple[Path, ...], bucket: str, run_date: str) -> None:
    import boto3

    s3 = boto3.client("s3")
    for path in files:
        key = f"nightly-reports/{run_date}/{path.name}"
        s3.upload_file(str(path), bucket, key)
        log.info("Uploaded s3://%s/%s", bucket, key)


def main() -> int:
    run_date = datetime.datetime.now(datetime.timezone.utc).strftime("%Y-%m-%d")
    report_dir = Path(os.getenv("REPORT_DIR", "/var/reports"))

    log.info("Querying SIS database at %s/%s", os.getenv("DB_HOST", "sis-mysql"), os.getenv("DB_NAME", "desc_sis"))
    rows = fetch_enrollment_summary()
    json_path, csv_path = write_reports(rows, report_dir, run_date)
    log.info("Generated %s and %s (%d grouped rows)", json_path, csv_path, len(rows))

    s3_bucket = os.getenv("S3_BUCKET", "").strip()
    if s3_bucket:
        upload_to_s3((json_path, csv_path), s3_bucket, run_date)
    else:
        log.info("S3_BUCKET not set; skipping cloud upload (local/staging mode).")

    return 0


if __name__ == "__main__":
    sys.exit(main())
