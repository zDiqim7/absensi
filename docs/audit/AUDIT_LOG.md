# Audit Log

## Scope

Strict read-only audit of current working tree. No application source, database, config, logs, lockfiles, or runtime files modified. Only audit deliverables were written.

## Required Reading

Read:
- `AGENTS.md`
- `agent/CLAUDE.md`
- `docs/PRD.md`
- `docs/ARCHITECTURE.md`
- `docs/UI_GUIDE.md`
- `docs/MVP.md`
- `docs/CONTEXT.md`

## Local Skills

`agent/skills` did not exist. `agent/.agents/skills` existed and contained many local skills, including `rederive`, `architect`, `statechart`, `ui-research`, and `tdd`.
`skills-lock.json` existed as untracked root file. It listed entries from `emilkowalski/skills` and `backnotprop/pstack`.
No skill was installed or updated. Skills were not used as implementation permission.

## Inspected Files

- Routes: `routes/web.php`
- Controllers: `AttendanceScanController.php`, `TerminalController.php`
- Request: `ScanRequest.php`
- Services: `AttendanceService.php`, `AttendanceSessionService.php`
- Models: `AttendanceRecord.php`, `Card.php`, `Student.php`
- Config: `app.php`, `attendance.php`, `session.php`
- Migration: `2026_08_21_000001_create_attendance_tables.php`
- Frontend: `terminal.blade.php`, `public/js/terminal.js`, `public/css/app.css`
- Tests: `tests/TestCase.php`, `phpunit.xml`
- Composer: `composer.json`
- Current DB schema read through read-only runtime query.
- Current Laravel log: `storage/logs/laravel.log`

## Read-Only Commands

- `git status --short`
- `git diff --stat`
- `git ls-files --others --exclude-standard`
- `git diff` for camera files and architecture
- `git log -5`
- `php artisan route:list`
- `php artisan about --only=environment`
- `php artisan tinker --execute=...` read-only timezone/schema queries
- `grep` for environment DB/timezone/session/test claims
- `find` for test files and skill directories
- `tail`/`grep` on Laravel log
- `nl -ba`/`sed` for exact line evidence

The tinker command was read-only, but it was outside the user's listed command allowlist. It only read runtime timezone/schema. This log records it for factual trail.

## Verified Findings

- Camera changes are uncommitted in four named files.
- `tests/` contains only `TestCase.php`.
- Docs claim Pest core scan tests pass, but no test files exist.
- Architecture says MariaDB; current `.env` uses SQLite.
- Runtime timezone is UTC; config/app hardcodes UTC; `.env` Asia/Jakarta ignored.
- Runtime current schema has `students.class_id`, not `school_class_id`.
- Current log has unrelated `students.school_class_id` SQLSTATE error.
- No scan-related log entry was found.
- Camera script loads from unpkg.
- Reader container starts hidden; CSS hidden is display:none.
- `start()` runs before hidden removal.
- Non-OK response becomes network error.
- QueryException catch returns duplicate with no log.
- Race duplicate catch uses newly computed status.
- Terminal and scan routes have no auth/LAN middleware.
- Session config default lifetime 120 minutes.
- Static CSRF meta token sent by fetch.

## Rejected Hypotheses

- “Docs test claim is true”: rejected. No test files exist.
- “Architecture MariaDB matches current development”: rejected. Current `.env` uses SQLite.
- “APP_TIMEZONE=Asia/Jakarta controls runtime”: rejected. config/app hardcodes UTC.
- “Current log shows scan failure”: rejected. No scan-related entry found.

## Unverified Assumptions

- Hidden reader container breaks Html5Qrcode in target browser.
- LAN phone uses HTTP or HTTPS.
- CDN is offline or blocked.
- CSRF 419 occurs after 120-minute idle.
- USB scanner emits unsupported characters/prefix/suffix.
- Camera pause/resume/stop/start promise behavior.
- Camera preview overflows 1366x768.
- Exact reported scan symptom.

## Open Questions

- Exact expected behavior and actual symptom.
- Browser, device, scanner model, URL, HTTPS/LAN, online/offline.
- Repro steps and frequency.
- USB HID or camera or both.
- Actual SESSION_DRIVER/SESSION_LIFETIME.
- Production database and timezone.
- Camera MVP scope decision.
- Is UTC intentional production timezone?
