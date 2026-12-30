# Read-Only Audit Report

## Executive Summary

Detected stack: Laravel 13.26.1, PHP 8.5.14 runtime, Blade, vanilla JavaScript, static CSS/JS, SQLite current development database, `simplesoftwareio/simple-qrcode`. Composer requires PHP `^8.3` and Laravel `^13.17`.

Working tree is dirty. Current camera changes are uncommitted in `public/js/terminal.js`, `resources/views/terminal.blade.php`, `public/css/app.css`, and `docs/ARCHITECTURE.md`. Audit target is current working tree. No source was modified.

Top 3 blockers:
1. Backend time is hardcoded to UTC, while school operation is Indonesia/Jakarta. Attendance window and late threshold currently use UTC clock values.
2. All HTTP non-OK responses become “Server Tidak Terjangkau”; 419 CSRF expiry, 422 validation, and 500 server errors are indistinguishable.
3. Camera path has unverified secure-context/CDN/hidden-container failure modes. USB HID path has no confirmed reproduction details.

## Findings

| ID | Severity | Layer | Location | Evidence | Impact | Recommended Fix |
|---|---|---|---|---|---|---|
| F-01 | P0 | BE/Flow | `config/app.php:68`, `config/attendance.php:10-12`, `app/Services/AttendanceService.php:54-69`, `app/Services/AttendanceSessionService.php:43-49` | `timezone` is hardcoded `UTC`. `.env` has `APP_TIMEZONE=Asia/Jakarta`, but config ignores it. Runtime `php artisan about` and `tinker` read UTC. `now()` and session window compare UTC time. | 05:30-09:00 window becomes 12:30-16:00 WIB. 07:00 late threshold becomes 14:00 WIB. Attendance can be accepted or marked late at wrong local time. | Set application timezone to Asia/Jakarta or explicit environment value; verify all server time, session, status, and UI expectations. |
| F-02 | P0 | FE/Flow | `public/js/terminal.js:106-113` | Every `!res.ok` throws. Catch always calls `renderNetworkError()`. | 419, 422, 500, and offline all show “Server Tidak Terjangkau”. Users cannot distinguish CSRF expiry, invalid input, or server failure. | Parse status/body; render distinct 419/422/500/offline messages and recovery actions. |
| F-03 | P0 | FE/Camera | `resources/views/terminal.blade.php:27`, `public/css/app.css:35`, `public/js/terminal.js:210-220` | Reader starts with `hidden`; CSS `.hidden` is `display:none !important`. `start()` runs before hidden removal. | Possible Html5Qrcode start/preview failure when container has no layout. Library behavior not verified by browser reproduction. | Remove hidden before `start()`, or verify library start behavior in target browsers. |
| F-04 | P0 | FE/Camera | `resources/views/terminal.blade.php:59`, `public/js/terminal.js:201-228`, `docs/ARCHITECTURE.md:26-29` | Script loads from unpkg. Missing global is handled, but secure context and LAN HTTP failures are collapsed into generic camera unavailable message. | Offline/CDN failure blocks camera. LAN phone HTTP is not secure context; camera permission/getUserMedia can fail. | Decide CDN vs local library; add secure-context precheck; show exact HTTPS/LAN recovery. |
| F-05 | P0 | BE | `app/Services/AttendanceService.php:104-121` | Catch `(QueryException)` returns duplicate for every query exception, with no `Log` call. | DB outage, schema error, constraint error, or other query failure is masked as duplicate. PRD requires errors logged. | Catch only duplicate unique-constraint violation; log every other QueryException with context; rethrow or return server error. |
| F-06 | P0 | BE/Flow | `app/Services/AttendanceService.php:87-103,104-121` | Existing record lookup returns existing status. Race catch builds duplicate response from newly computed `$status`, not existing record. | Concurrent scan race can show wrong status/time for duplicate. | On unique violation, fetch existing record and return its actual status/scanned_at. |
| F-07 | P0 | BE/Flow | `routes/web.php:15-17`, `app/Http/Controllers/AttendanceScanController.php:14-20`, `app/Http/Requests/ScanRequest.php:13-26` | Terminal and scan endpoint have no auth/LAN middleware. Request is authorized true. | Endpoint is reachable from any network that can reach server. Docs say kiosk/LAN only, but code has no LAN enforcement. | Define kiosk trust boundary; enforce LAN allowlist or dedicated kiosk auth/token if server is exposed. |
| F-08 | P0 | FE/Flow | `resources/views/terminal.blade.php:5`, `public/js/terminal.js:33-34,96-104`, `config/session.php:34-42` | Static CSRF meta token is sent. Session lifetime default 120 minutes; static token is tied to session. | Kiosk left idle beyond session lifetime gets 419. JS shows network error. | Refresh CSRF/session on long-lived kiosk, or explicit session/CSRF recovery with reload/re-auth flow. |
| F-09 | P1 | FE/Flow | `public/js/terminal.js:73-88,91-114,187-199,210-215` | USB global keydown buffer; camera callback calls submit; busy blocks keyboard; camera scan calls pause. | Interaction state is mostly locked, but camera pause/resume errors and stop/start edge cases are unverified. | Browser-level tests for USB/camera overlap, repeated decode, stop/start, pause/resume rejection. |
| F-10 | P1 | BE/API | `app/Http/Controllers/AttendanceScanController.php:14-20`, `app/Http/Requests/ScanRequest.php:20-25` | Domain errors return HTTP 200 JSON. Validation 422. CSRF 419. Server 500. | API contract does not use HTTP semantics for domain outcomes. Client currently cannot distinguish status/body reliably. | Define contract: HTTP 2xx for accepted domain result, 4xx/5xx for request/server failures, or explicit stable outcome codes. |
| F-11 | P1 | Docs/Tests | `docs/CONTEXT.md:30`, `tests/TestCase.php:1-10`, `phpunit.xml:8-15` | Docs claim Pest core scan tests pass. `tests/` has only `TestCase.php`. PHPUnit suites point to absent Unit/Feature directories. | Claimed test coverage is false. Regressions cannot be proven. | Remove claim or add real scan tests; run existing test command only when allowed. |
| F-12 | P1 | Docs/DB | `docs/ARCHITECTURE.md:4`, `.env:DB_CONNECTION=sqlite`, `php artisan about` | Architecture says MariaDB. Current `.env` uses SQLite. Runtime `php artisan about` local environment. | MariaDB-specific behavior and schema behavior are untested. Docs/code mismatch. | Document SQLite dev/current, MariaDB production target; verify migrations and SQL behavior on both. |
| F-13 | P1 | UI | `public/css/app.css:450-477,553-568`, `resources/views/terminal.blade.php:20-27` | Terminal ready state contains instruction, controls, message, and camera preview. Desktop CSS has no overflow-y. Mobile breakpoint only max-width 600. | Camera preview at 1366x768 or narrow phone may overflow/clipped. Actual height depends Html5Qrcode dashboard. | Measure target 1366x768 and phone; define preview max-height/overflow; keep instruction dominant. |
| F-14 | P2 | FE/UX | `public/js/terminal.js:163-174` | All non-OK responses render “Server Tidak Terjangkau”, “Kesalahan”, “Periksa koneksi server”. | 419/422/500 recovery is misleading and no action is offered. | Status-specific messages and actions: reload for 419, correct input for 422, retry/reload for 500. |
| F-15 | P2 | BE/Flow | `app/Http/Controllers/AttendanceScanController.php:16-18` | Active device lookup by request ID. Inactive ID becomes null; scan proceeds with no device. | Inactive/stale device can still scan, but record loses device attribution. | Reject inactive/missing device ID or explicitly use a kiosk device policy. |

## Exact Scanning Root-Cause Trace

### Confirmed Facts

1. USB HID: global `keydown` collects only `[a-zA-Z0-9\-]`, Enter submits buffer, idle 400 ms submits buffer. `public/js/terminal.js:66-88`.
2. Camera: click calls `startCamera()`. Missing `window.Html5Qrcode` shows CDN load message. `start()` uses environment camera, fps 10, qrbox 240x240. Decoded text calls submit with source camera. `public/js/terminal.js:201-228`.
3. Both methods call same `fetch('/attendance/scan')` JSON request with identifier and device_id. `public/js/terminal.js:91-105`.
4. CSRF meta token is static in terminal page; request sends `X-CSRF-Token`. `resources/views/terminal.blade.php:5`, `public/js/terminal.js:33-34,96-104`.
5. Route has no auth middleware. `routes/web.php:15-17`.
6. Controller resolves active device, then service scans identifier. `app/Http/Controllers/AttendanceScanController.php:14-20`.
7. ScanRequest requires string identifier max 100; device_id nullable integer existing devices. `app/Http/Requests/ScanRequest.php:20-25`.
8. Service looks up card, active card/student, lazy session, open session, window, existing record, then transaction insert. `app/Services/AttendanceService.php:24-121`.
9. QueryException catch returns duplicate with no logging. `app/Services/AttendanceService.php:104-121`.
10. JSON response always HTTP 200 for domain results. `app/Http/Controllers/AttendanceScanController.php:18-20`.
11. Browser `render()` accepts `kind`; result reset 4 seconds. `public/js/terminal.js:116-160,177-184`.
12. Non-OK response always becomes network error. `public/js/terminal.js:106-113,163-174`.

### USB HID Path

1. Scanner sends keystrokes + Enter.
2. Global keydown adds allowed characters to buffer.
3. Enter submits; idle 400 ms also submits.
4. `busy` blocks all keyboard input during request.
5. Fetch POST.
6. 422 validation, 419 CSRF, 500 server, or offline all become network error.
7. Domain unknown/inactive/session/outside-window/duplicate return HTTP 200 JSON and render.
8. 4 seconds later reset ready.

Confirmed blocker for USB: no exact reported symptom, browser, device, URL, HTTPS/LAN, repro steps, or expected behavior. Cannot reproduce from provided details.

### Camera Path

1. Camera button is in ready state.
2. CDN script loads from unpkg.
3. Missing global shows CDN load message.
4. `start()` runs while reader container has `hidden`.
5. On success, container hidden removed and preview shown.
6. Decoded text submits; camera pauses.
7. Fetch/response/reset same as USB.

### Ranked Hypotheses

H-01: Hidden reader container breaks Html5Qrcode start/preview. Evidence: hidden container + start before removal. Unverified because library behavior and browser reproduction missing.
H-02: LAN phone HTTP cannot use camera secure context. Evidence: docs say HTTPS required; current URL can be HTTP/LAN. Unverified because exact URL, browser, and device missing.
H-03: CDN offline failure blocks camera. Evidence: unpkg script + global check. Confirmed code behavior; actual offline reproduction missing.
H-04: 419 CSRF after long kiosk idle. Evidence: static token, session lifetime default 120, 419 mapped network error. Actual `.env` SESSION_LIFETIME and idle duration missing.
H-05: Camera start hidden container is only issue. Unverified.
H-06: USB scanner emits characters outside allowed regex or prefix/suffix. Unverified; exact scanner model/repro missing.

## Proposed Runtime Debug Logging Plan

Do not insert logs into source during audit.

1. Browser console: `scan_input_received` with source, identifier length/hash, timestamp, busy state.
2. Browser: `scan_request` with status, response status, response body outcome, elapsed ms, online state.
3. Browser: `camera_start` with secure context, `window.Html5Qrcode`, URL protocol, permission result, start promise outcome.
4. Browser: `camera_pause_resume_stop` with active/paused state and promise rejection.
5. Server: request identifier hash, source, device_id, request_id, response status/outcome.
6. Server: card lookup result, active/inactive, student active, session id/status/window.
7. Server: existing record lookup, transaction insert outcome, unique violation SQLSTATE, existing record fetch.
8. Server: QueryException class/SQLSTATE/error code, query category, request_id. Never log full QR identifier or secrets.
9. Server: CSRF 419 request_id, session ID hash, session age, cookie presence.
10. Correlate browser request_id and server request_id.

## Confirmed Facts vs Assumptions/Open Questions

### Confirmed Facts

- Current working tree camera changes are uncommitted.
- `tests/` has only `TestCase.php`.
- Docs claim Pest core scan tests pass, but test files do not exist.
- Architecture says MariaDB; current `.env` uses SQLite.
- Runtime timezone is UTC; config/app hardcodes UTC; `.env` Asia/Jakarta is ignored.
- Current log has unrelated `students.school_class_id` SQLSTATE error, but no scan-related entries found.
- Camera script is unpkg CDN.
- Camera reader starts hidden.
- Non-OK responses become network error.
- QueryException catch masks all query failures as duplicate.
- Duplicate race catch uses newly computed status.
- Kiosk and scan routes have no auth/LAN middleware.

### Assumptions / Open Questions

- Exact reported scanning symptom is missing.
- Expected behavior is missing.
- Browser, device, scanner model, URL, HTTPS/LAN, online/offline, repro steps missing.
- Which method failed: USB HID, camera, or both?
- Does hidden reader container actually break Html5Qrcode in target browser?
- Does LAN phone access HTTP or HTTPS?
- What is actual `.env` SESSION_LIFETIME and SESSION_DRIVER?
- Does current server have MariaDB available?
- Is camera scanning MVP or experimental scope? Current working tree says uncommitted camera changes.
- Is UTC intentionally production time or accidental config mismatch?
- What is exact production deployment timezone and database?
- Does USB scanner emit Enter, CR, prefix/suffix, uppercase, or unsupported characters?

## Audit Log Reference

See `docs/audit/AUDIT_LOG.md` for factual command/file trail.
