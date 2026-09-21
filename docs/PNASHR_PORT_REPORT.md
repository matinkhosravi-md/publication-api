# Pnashr port report — remote Book/Sound storage fix

Date: 2026-09-19  
Target: `apipnashr`  
Reference (read-only): `api`

## Scope of this update
This update finalizes the production architecture mismatch for Book/Sound media conversion.

- `api` was not modified.
- No SSH, deploy, production DB access, migration, or production file writes were performed.
- Existing Video production flow was preserved.

## Implemented architecture

### Video (unchanged)
- Keeps current working production model:
  - `moveOutFileFromTmp()` mover path
  - remote conversion script `/usr/local/bin/pnashr_convert_video.sh`
- `ConvertVideo` remains unchanged.

### Book (changed to remote conversion)
- `ConvertBook` no longer performs local qpdf processing on webserver product path.
- It now:
  1. normalizes staged tmp filename safely
  2. executes remote script `/usr/local/bin/pnashr_convert_book.sh`
  3. parses `OK:` output for `main`, `sample`, `pages`, `size`, `sample_size`
  4. updates/creates DB row only after successful remote result parsing

### Sound (changed to remote conversion)
- `ConvertSound` no longer performs local `FFmpeg::getLength()` / `FFmpeg::createSample()`.
- It now:
  1. normalizes staged tmp filename safely
  2. executes remote script `/usr/local/bin/pnashr_convert_sound.sh`
  3. parses `OK:` output for `main`, `sample`, `duration`
  4. updates/creates DB row only after successful remote result parsing

### Bulk Import compatibility (preserved)
- Bulk staging remains `remote-sftp:tmp/bulk-<task>-<uuid>.<ext>`.
- Bulk continues using shared `ConvertBook`/`ConvertVideo`/`ConvertSound` jobs.
- Final media validation still reads from `remote-sftp`:
  - video HLS (recursive dependency validation)
  - book/sound main+sample files
- Validation failure behavior remains fail-closed with rollback/disable semantics.

## Files changed for this fix

### Modified
- `app/Jobs/ConvertBook.php`
- `app/Jobs/ConvertSound.php`
- `app/helpers.php`
- `tests/Feature/PnashrMediaWorkflowTest.php`
- `tests/Feature/PnashrPortArchitectureTest.php`
- `CODEX_PROGRESS.md`
- `docs/PNASHR_PORT_REPORT.md`

### Added
- `scripts/storage/pnashr_convert_book.sh`
- `scripts/storage/pnashr_convert_sound.sh`
- `tests/Feature/RemoteBookSoundConversionTest.php`

## Remote scripts created (repo artifacts)
- `scripts/storage/pnashr_convert_book.sh`
- `scripts/storage/pnashr_convert_sound.sh`

### Intended production install paths
- `/usr/local/bin/pnashr_convert_book.sh`
- `/usr/local/bin/pnashr_convert_sound.sh`

## Helper changes and rationale
`app/helpers.php` received focused additions only:
- `normalizeTmpFilename()` to normalize `tmp/...` inputs and reject unsafe paths.
- `runStorageScript()` to execute storage scripts safely using SSH with:
  - `BatchMode=yes`
  - `IdentitiesOnly=yes`
  - `escapeshellarg` for script path and all string args
  - deterministic `OK:` success contract parsing behavior

No `moveOutFileFromTmpRemote()` function was introduced.
Existing `moveOutFileFromTmp()` remains available for video path compatibility.

## DB behavior / idempotency

### Book
- Retry-safe upsert behavior without schema changes:
  - update latest non-deleted `books` row by `episode_id` when present
  - otherwise create new row
- avoids duplicate active rows on retry.
- course episode count increments only when a new row is created.

### Sound
- Same retry-safe behavior as Book for `sounds` table.
- avoids duplicate active rows on retry.
- course episode count increments only when a new row is created.

No UNIQUE migration/constraint was added.

## Security characteristics
- PHP side:
  - numeric episode validation
  - strict tmp filename normalization
  - shell args escaped
  - no password logging added
- Scripts:
  - `set -euo pipefail`
  - base path fixed to `/storage/pnashrpub/products`
  - path traversal and unsafe filename rejection
  - explicit `ERR:` with non-zero exit
  - single predictable final `OK:` line on success
  - avoids destructive deletes before output validity checks

## Final validation status

- Full suite: **104 tests, 1063 assertions, 0 failures/errors**
- Targeted remote subset: **17 tests, 200 assertions, 0 failures/errors**
- Port audit:
  - Changed/new application files checked for App imports: **58**
  - New feature routes resolved: **26**
  - Missing imports/actions: **[]**
- PHP lint passed on modified/new PHP files for this task.
- Script syntax checks passed for both new storage scripts.

## Confirmed constraints
- `api` remained unchanged/read-only.
- `ConvertVideo` remained unchanged.
- No reference to `moveOutFileFromTmpRemote()` introduced.
- Book/Sound local webserver media processing path removed from converters.
- No local `vendor`, `storage`, or `public` directories created under `apipnashr`.

## Remaining production assumptions / blockers
1. Storage Server must have:
   - `/usr/bin/qpdf`
   - `/usr/bin/ffmpeg`
   - `/storage/pnashrpub/products/books/demo.pdf`
2. Storage script execution account must have rw access to:
   - `/storage/pnashrpub/products/tmp`
   - `/storage/pnashrpub/products/books/<episode_id>`
   - `/storage/pnashrpub/products/sounds/<episode_id>`
3. Worker env/keys must correctly target Storage Server:
   - `SFTP_HOST`, `SFTP_USERNAME`, `STORAGE_SSH_KEY`

## Exact manual deployment actions (required later)
1. Deploy updated app/test-reviewed files listed in this report from `apipnashr`.
2. Install scripts on Storage Server:
   - `scripts/storage/pnashr_convert_book.sh` -> `/usr/local/bin/pnashr_convert_book.sh`
   - `scripts/storage/pnashr_convert_sound.sh` -> `/usr/local/bin/pnashr_convert_sound.sh`
3. Set executable permissions (example):
   - `chmod 755 /usr/local/bin/pnashr_convert_book.sh /usr/local/bin/pnashr_convert_sound.sh`
4. Verify script execution account permissions on the storage base path.
5. Run manual smoke checks for manual upload and bulk import for book/sound.

No deployment was executed from this session.
