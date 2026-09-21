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

duration_from_seconds() {
  local seconds="$1"
  local h m s
  h=$((seconds / 3600))
  m=$(((seconds % 3600) / 60))
  s=$((seconds % 60))
  printf '%02d:%02d:%02d' "$h" "$m" "$s"
}

[[ $# -ge 5 ]] || fail "usage: episode_id source_name main_name sample_name sample_seconds"

EPISODE_ID="$1"
SOURCE_NAME="$2"
MAIN_NAME="$3"
SAMPLE_NAME="$4"
SAMPLE_SECONDS="$5"

[[ "$EPISODE_ID" =~ ^[1-9][0-9]*$ ]] || fail "invalid_episode_id"
[[ "$SAMPLE_SECONDS" =~ ^[1-9][0-9]*$ ]] || fail "invalid_sample_seconds"
safe_basename "$SOURCE_NAME" || fail "invalid_source_name"
safe_basename "$MAIN_NAME" || fail "invalid_main_name"
safe_basename "$SAMPLE_NAME" || fail "invalid_sample_name"

SOURCE_FILE="$TMP_DIR/$SOURCE_NAME"
DEST_DIR="$BASE_DIR/sounds/$EPISODE_ID"
MAIN_DEST="$DEST_DIR/$MAIN_NAME"
SAMPLE_DEST="$DEST_DIR/$SAMPLE_NAME"

[[ -f "$SOURCE_FILE" ]] || fail "source_not_found"
[[ ! -e "$MAIN_DEST" ]] || fail "main_already_exists"
[[ ! -e "$SAMPLE_DEST" ]] || fail "sample_already_exists"

mkdir -p "$DEST_DIR"
WORK_DIR="$(mktemp -d "$DEST_DIR/.sound-work-XXXXXX")"
trap 'rm -rf "$WORK_DIR"' EXIT

MAIN_WORK="$WORK_DIR/main.$(printf '%s' "$MAIN_NAME" | awk -F. '{print $NF}')"
SAMPLE_WORK="$WORK_DIR/sample.$(printf '%s' "$SAMPLE_NAME" | awk -F. '{print $NF}')"

cp -p "$SOURCE_FILE" "$MAIN_WORK" || fail "copy_main_failed"
ffmpeg -y -hide_banner -loglevel error -i "$MAIN_WORK" -ss 0 -t "$SAMPLE_SECONDS" -strict -2 "$SAMPLE_WORK" || fail "sample_convert_failed"

[[ -s "$MAIN_WORK" ]] || fail "empty_main_output"
[[ -s "$SAMPLE_WORK" ]] || fail "empty_sample_output"

DURATION="$(ffmpeg -i "$MAIN_WORK" 2>&1 | sed -n 's/.*Duration: \([0-9][0-9]:[0-9][0-9]:[0-9][0-9]\).*/\1/p' | head -n1 || true)"
if [[ -z "$DURATION" ]] && command -v ffprobe >/dev/null 2>&1; then
  RAW_SECONDS="$(ffprobe -v error -show_entries format=duration -of default=nw=1:nk=1 "$MAIN_WORK" 2>/dev/null | awk '{print int($1)}' || true)"
  if [[ "$RAW_SECONDS" =~ ^[0-9]+$ ]]; then
    DURATION="$(duration_from_seconds "$RAW_SECONDS")"
  fi
fi
[[ "$DURATION" =~ ^[0-9]{2}:[0-9]{2}:[0-9]{2}$ ]] || fail "duration_not_detected"

mv "$MAIN_WORK" "$MAIN_DEST" || fail "move_main_failed"
mv "$SAMPLE_WORK" "$SAMPLE_DEST" || fail "move_sample_failed"
rm -f "$SOURCE_FILE" || fail "cleanup_source_failed"

printf 'OK:main=%s sample=%s duration=%s\n' "$MAIN_NAME" "$SAMPLE_NAME" "$DURATION"
