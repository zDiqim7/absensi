# AI Agent Handoff — Current Project Condition

This document is a ready-to-paste project context for a new AI agent.

## Scope of This Handoff

Explain the current repository condition, not a desired future architecture.
Give the agent enough context to:

- understand the product and stack;
- respect current working-tree changes;
- identify current confirmed blockers;
- distinguish confirmed facts from open questions;
- choose the correct files and docs to read;
- avoid implementing fixes unless the user explicitly asks;
- avoid overwriting uncommitted work.

This handoff does not replace reading project docs or source.

## Project in One Paragraph

Sistem absensi sekolah berbasis kartu QR untuk siswa. Aplikasi Laravel fullstack menggunakan Blade dan vanilla JavaScript. Terminal `/terminal` is a no-login kiosk. USB HID QR scanner sends identifier keystrokes ending in Enter, or current uncommitted camera work uses `html5-qrcode` browser camera. Both methods POST identifier to `/attendance/scan`. Backend validates card/student/session/window, prevents duplicate attendance per student per day, determines present/late, writes `attendance_records`, and returns JSON for terminal UI.

## Detected Stack

- Laravel 13.26.1 runtime.
- PHP 8.5.14 runtime.
- Composer requires PHP `^8.3` and Laravel `^13.17`.
- Blade templates.
- Vanilla JavaScript.
- Static CSS/JS in `public/css` and `public/js`.
- No Vite/npm frontend build step.
- Extra Composer package: `simplesoftwareio/simple-qrcode`.
- Current development `.env`: `DB_CONNECTION=sqlite`.
- Architecture doc says MariaDB.
- Current `.env`: `APP_TIMEZONE=Asia/Jakarta`.
- `config/app.php` currently hardcodes timezone `UTC`.
- Current `.env`: `SESSION_DRIVER=database`, `SESSION_LIFETIME=120`.
- Current test directory contains only `tests/TestCase.php`.

## Current Working Tree

Dirty working tree. Do not revert or overwrite unrelated changes.

Uncommitted/modified files:

- `.env.example` deleted.
- `.gitignore` modified.
- `AGENTS.md` modified.
- `README.md` modified.
- `docs/ARCHITECTURE.md` modified.
- `public/css/app.css` modified.
- `public/js/terminal.js` modified.
- `resources/views/terminal.blade.php` modified.

Untracked:

- `docs/audit/`
- `skills-lock.json`

Camera scanning changes are uncommitted in:

- `public/js/terminal.js`
- `resources/views/terminal.blade.php`
- `public/css/app.css`
- `docs/ARCHITECTURE.md`

Treat current working tree as current product state. Camera work is experimental/uncommitted and not listed as MVP in `docs/MVP.md`.

## Required Reading

Before any feature change, read:

- `AGENTS.md`
- `agent/CLAUDE.md`
- `docs/PRD.md`
- `docs/ARCHITECTURE.md`
- `docs/UI_GUIDE.md`
- `docs/MVP.md`
- `docs/CONTEXT.md`

For current audit context, read:

- `docs/audit/AUDIT_REPORT.md`
- `docs/audit/MVP_AND_REMEDIATION_PLAN.md`
- `docs/audit/AUDIT_LOG.md`

For current implementation, inspect:

- `routes/web.php`
- `app/Http/Controllers/AttendanceScanController.php`
- `app/Http/Requests/ScanRequest.php`
- `app/Services/AttendanceService.php`
- `app/Services/AttendanceSessionService.php`
- `public/js/terminal.js`
- `resources/views/terminal.blade.php`
- `config/app.php`
- `config/attendance.php`
- `config/session.php`
- `database/migrations/2026_08_21_000001_create_attendance_tables.php`

## Core Flow

1. User opens `/terminal`.
2. Terminal is kiosk/no-login.
3. USB HID scanner sends identifier keystrokes ending with Enter.
4. Current JS global keydown collects allowed characters.
5. Enter submits buffer; idle 400 ms also submits buffer.
6. Camera work can decode QR with `html5-qrcode` and submit decoded text.
7. Both methods POST JSON to `/attendance/scan`.
8. Request contains `identifier` and optional `device_id`.
9. CSRF token is sent in `X-CSRF-Token`.
10. `AttendanceScanController` resolves active device.
11. `ScanRequest` validates identifier max 100 and optional existing device ID.
12. `AttendanceService` validates card, active card/student, lazy daily session, open session, attendance window, duplicate record.
13. Status is present or late based on `late_after_at`.
14. Insert uses transaction and unique `(student_id, attendance_date)`.
15. JSON response renders terminal result.
16. Result resets after 4 seconds.

## Confirmed Current Blockers

1. Application timezone mismatch.

`config/app.php` hardcodes `UTC`.
`.env` has `APP_TIMEZONE=Asia/Jakarta`, but config ignores it.
Runtime `php artisan about` and read-only tinker showed UTC.
`now()` and session window use UTC.
This can shift 05:30-09:00 window and 07:00 late threshold by 7 hours.

2. HTTP error semantics are collapsed.

`public/js/terminal.js` throws for every non-OK response.
Catch always calls `renderNetworkError()`.
419 CSRF expiry, 422 validation, 500 server error, and offline state all appear as “Server Tidak Terjangkau”.

3. QueryException catch masks database failures.

`AttendanceService` catches every `QueryException` as duplicate.
No logging occurs.
DB outage, schema error, constraint error, or other query failure can appear as duplicate.

4. Race duplicate response uses wrong status.

Existing record lookup returns existing status/time.
If concurrent insert hits unique constraint, catch builds duplicate response from newly computed `$status` and current `$now`.
It does not fetch existing record.

5. Camera path has unverified failure modes.

Camera script loads from unpkg CDN.
Reader container starts with `hidden`/`display:none`.
`start()` runs before hidden removal.
LAN phone HTTP is not secure context for camera.
Exact browser/device/repro is missing.

6. USB HID exact symptom is missing.

No exact reported symptom, browser, scanner model, URL, HTTPS/LAN, online/offline, repro steps, or expected behavior was provided.
Audit can only rank hypotheses; it cannot claim USB HID root cause.

7. Kiosk trust boundary is code-level absent.

`/terminal` and `/attendance/scan` have no auth/LAN middleware.
Docs say kiosk/LAN only, but code has no LAN enforcement.
Endpoint is reachable from any network that can reach server.

8. Test claim is false.

`docs/CONTEXT.md` claims Pest core scan tests pass.
`tests/` contains only `TestCase.php`.
No core scan test files exist.

## Known Assumptions / Open Questions

- Exact reported scanning symptom.
- Expected behavior.
- Which method failed: USB HID, camera, or both.
- Browser, device, scanner model.
- URL, HTTP/HTTPS, localhost/LAN.
- Online/offline/CDN availability.
- Repro steps and frequency.
- Does hidden container actually break Html5Qrcode in target browser?
- Does LAN phone use HTTP or HTTPS?
- Actual SESSION_LIFETIME and idle duration.
- Is UTC intentional production timezone?
- Production database: SQLite or MariaDB?
- Is camera MVP or Post-MVP?
- Does USB scanner emit Enter, CR, prefix/suffix, unsupported characters?
- Does camera pause/resume/stop/start reject in target browser?

## Project Rules

- Use Laravel conventions.
- Business logic belongs in service classes, not Blade.
- Validation belongs in Form Request.
- No direct database query from views.
- Database changes require migrations.
- Update `docs/ARCHITECTURE.md` for database structure changes.
- Do not add package when Laravel can solve it.
- UI follows `docs/UI_GUIDE.md`.
- No decorative gradients.
- No all-rounded-card UI.
- Green only for successful attendance.
- Red for late/error.
- Yellow for duplicate/attention.
- Terminal optimized for 1366x768.
- Scanner instruction dominant.
- Result readable at distance.
- Return to ready state after 4 seconds.
- Error logging required.

## Working Style for New Agent

1. Ask what task is requested before assuming.
2. Read required project docs first.
3. Read current working-tree diff before editing.
4. Never revert or overwrite unrelated dirty changes.
5. Separate confirmed facts, hypotheses, and open questions.
6. For bug work, obtain exact symptom/repro before claiming root cause.
7. Do not claim tests pass unless existing test command was run and output shown.
8. Do not create tests unless user requested test work.
9. For implementation, use smallest surgical change.
10. Run relevant tests and formatter after changes.
11. Check Laravel log after changes.
12. Explain changed files and verification.
13. If task is audit-only/read-only, do not modify source.

## Suggested Agent Opening Message

“Saya membaca project sebagai Laravel fullstack absensi QR. Current working tree dirty, camera changes uncommitted, and audit deliverables exist. Before changes, I will read AGENTS.md, required docs, current diff, and relevant scan files. I will separate confirmed facts from hypotheses and ask for exact symptom/repro if scanning is the task.”

## Suggested Task Prompt Template

“Kerjakan [task] pada repository absensi. Current working tree dirty; do not revert unrelated changes. Read AGENTS.md, agent/CLAUDE.md, PRD, ARCHITECTURE, UI_GUIDE, MVP, CONTEXT, and current diff. Treat camera changes in terminal.js, terminal.blade.php, app.css, and ARCHITECTURE.md as current uncommitted work. For scanning bugs, obtain exact symptom/repro before root-cause claim. Separate confirmed facts, hypotheses, open questions. Do not claim tests pass unless run. [specific acceptance criteria].”
