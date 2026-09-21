#!/usr/bin/env bash
set -euo pipefail

BASE_DIR="/storage/pnashrpub/products"
TMP_DIR="$BASE_DIR/tmp"

fail() {
  echo "ERR:$1"
  exit 1
}

safe_basename() {
  local value="$1"
  [[ -n "$value" ]] || return 1
  [[ "$value" != */* ]] || return 1
  [[ "$value" != *".."* ]] || return 1
  [[ "$value" =~ ^[A-Za-z0-9._-]+$ ]] || return 1
  return 0
}

file_size() {
  local path="$1"
  if size=$(stat -c%s "$path" 2>/dev/null); then
    echo "$size"
    return 0
  fi
  wc -c < "$path" | tr -d '[:space:]'
}

[[ $# -ge 8 ]] || fail "usage: episode_id source_name main_name sample_name password sample_percentage sample_min_page sample_max_page"

EPISODE_ID="$1"
SOURCE_NAME="$2"
MAIN_NAME="$3"
SAMPLE_NAME="$4"
PASSWORD="$5"
SAMPLE_PERCENTAGE="$6"
SAMPLE_MIN_PAGE="$7"
SAMPLE_MAX_PAGE="$8"

[[ "$EPISODE_ID" =~ ^[1-9][0-9]*$ ]] || fail "invalid_episode_id"
[[ "$SAMPLE_PERCENTAGE" =~ ^[0-9]+$ ]] || fail "invalid_sample_percentage"
[[ "$SAMPLE_MIN_PAGE" =~ ^[0-9]+$ ]] || fail "invalid_sample_min_page"
[[ "$SAMPLE_MAX_PAGE" =~ ^[0-9]+$ ]] || fail "invalid_sample_max_page"
safe_basename "$SOURCE_NAME" || fail "invalid_source_name"
safe_basename "$MAIN_NAME" || fail "invalid_main_name"
safe_basename "$SAMPLE_NAME" || fail "invalid_sample_name"
[[ "${SOURCE_NAME##*.}" =~ ^[Pp][Dd][Ff]$ ]] || fail "source_must_be_pdf"
[[ "${MAIN_NAME##*.}" =~ ^[Pp][Dd][Ff]$ ]] || fail "main_must_be_pdf"
[[ "${SAMPLE_NAME##*.}" =~ ^[Pp][Dd][Ff]$ ]] || fail "sample_must_be_pdf"
[[ -n "$PASSWORD" ]] || fail "empty_password"

SOURCE_FILE="$TMP_DIR/$SOURCE_NAME"
DEST_DIR="$BASE_DIR/books/$EPISODE_ID"
DEMO_FILE="$BASE_DIR/books/demo.pdf"
MAIN_DEST="$DEST_DIR/$MAIN_NAME"
SAMPLE_DEST="$DEST_DIR/$SAMPLE_NAME"

[[ -f "$SOURCE_FILE" ]] || fail "source_not_found"
[[ -f "$DEMO_FILE" ]] || fail "demo_not_found"
[[ ! -e "$MAIN_DEST" ]] || fail "main_already_exists"
[[ ! -e "$SAMPLE_DEST" ]] || fail "sample_already_exists"

mkdir -p "$DEST_DIR"
WORK_DIR="$(mktemp -d "$DEST_DIR/.book-work-XXXXXX")"
trap 'rm -rf "$WORK_DIR"' EXIT

SAMPLE_RAW="$WORK_DIR/sample_raw.pdf"
MAIN_WORK="$WORK_DIR/main.pdf"
SAMPLE_WORK="$WORK_DIR/sample.pdf"

PAGES="$(qpdf --show-npages "$SOURCE_FILE" 2>/dev/null || true)"
[[ "$PAGES" =~ ^[0-9]+$ ]] || fail "invalid_page_count"
(( PAGES > 0 )) || fail "invalid_page_count"

TO_PAGE=$(( (PAGES * SAMPLE_PERCENTAGE + 99) / 100 ))
if (( TO_PAGE < SAMPLE_MIN_PAGE )); then TO_PAGE="$SAMPLE_MIN_PAGE"; fi
if (( TO_PAGE > SAMPLE_MAX_PAGE )); then TO_PAGE="$SAMPLE_MAX_PAGE"; fi
if (( TO_PAGE > PAGES )); then TO_PAGE="$PAGES"; fi
if (( TO_PAGE < 1 )); then TO_PAGE=1; fi

qpdf --empty --pages "$SOURCE_FILE" "1-$TO_PAGE" -- "$SAMPLE_RAW" || fail "sample_extract_failed"
qpdf --encrypt "$PASSWORD" "$PASSWORD" 256 -- "$SOURCE_FILE" "$MAIN_WORK" || fail "encrypt_failed"
qpdf --empty --pages "$SAMPLE_RAW" 1-z "$DEMO_FILE" 1-z -- "$SAMPLE_WORK" || fail "sample_append_demo_failed"

[[ -s "$MAIN_WORK" ]] || fail "empty_main_output"
[[ -s "$SAMPLE_WORK" ]] || fail "empty_sample_output"

mv "$MAIN_WORK" "$MAIN_DEST" || fail "move_main_failed"
mv "$SAMPLE_WORK" "$SAMPLE_DEST" || fail "move_sample_failed"
rm -f "$SOURCE_FILE" || fail "cleanup_source_failed"

MAIN_SIZE="$(file_size "$MAIN_DEST")"
SAMPLE_SIZE="$(file_size "$SAMPLE_DEST")"
[[ "$MAIN_SIZE" =~ ^[0-9]+$ ]] || fail "invalid_main_size"
[[ "$SAMPLE_SIZE" =~ ^[0-9]+$ ]] || fail "invalid_sample_size"

printf 'OK:main=%s sample=%s pages=%s size=%s sample_size=%s\n' "$MAIN_NAME" "$SAMPLE_NAME" "$PAGES" "$MAIN_SIZE" "$SAMPLE_SIZE"
