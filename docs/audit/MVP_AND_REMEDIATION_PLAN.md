# MVP and Remediation Plan

## MVP Boundary

### Must-have now

- USB HID QR scan on `/terminal`.
- POST `/attendance/scan` with CSRF protection.
- Active card/student validation.
- Lazy daily session and open/closed check.
- Local attendance window and late threshold.
- Duplicate prevention and existing record status.
- Present/late JSON outcome.
- 4-second result reset.
- Kiosk trust boundary: LAN-only or dedicated kiosk access.
- Distinct 419/422/500/offline UI.
- Error logging for server/DB failures.
- Actual test coverage for core scan flow.

### Post-MVP

- Camera scanning on phone or desktop.
- Local/self-hosted camera library.
- Detailed camera diagnostics.
- Device management policy.
- Rich kiosk session recovery.
- Multi-device/multi-terminal policy.
- Advanced monitoring and analytics.

### Cut

- NFC/RFID.
- Face recognition.
- Android app.
- WhatsApp notifications.
- Offline synchronization.
- Multi-school support.
- AI analytics.
- Absensi pulang.

## Camera Scope Decision

Camera scanning is currently uncommitted experimental scope. It is not listed in `docs/MVP.md` included scope. Keep camera as Post-MVP until USB HID core flow is stable and exact camera acceptance criteria exist.

If camera is promoted to MVP, acceptance must include HTTPS/LAN secure context, CDN or local library availability, permission denial, offline/CDN failure, hidden-container start, preview, decode, pause/resume, stop/start, USB/camera overlap, and 1366x768/phone layout.

## Phase Sequence

### Phase 1: Unblock scanning

1. Obtain exact symptom, expected behavior, browser, URL, device, repro steps.
2. Verify USB HID and camera separately.
3. Fix application timezone to Asia/Jakarta or explicit deployment timezone.
4. Fix CSRF 419 recovery for long-lived kiosk.
5. Fix HTTP status handling: 419/422/500/offline distinct.
6. Fix QueryException catch: only duplicate unique violation; log all other DB failures.
7. Fix race duplicate response to existing record status/time.
8. Verify USB HID end-to-end and camera only if camera scope is selected.

Acceptance:
- USB scanner with Enter submits exact identifier.
- Idle buffer submits after 400 ms.
- 422 shows validation message, 419 shows reload/session recovery, 500 shows server error, offline shows network error.
- DB failure is logged and not shown as duplicate.
- Concurrent duplicate shows existing status/time.
- Attendance window and late threshold use intended Jakarta local time.
- Kiosk recovery does not leave busy lock forever.

### Phase 2: Fix workflow/state

1. Define API contract for domain outcomes and server failures.
2. Define kiosk trust boundary.
3. Define inactive/missing device behavior.
4. Define session expiry and CSRF refresh.
5. Add request_id correlation.
6. Add runtime debug logging plan.
7. Add real core scan tests.

Acceptance:
- Domain outcome HTTP contract documented and stable.
- Kiosk endpoint cannot be reached outside approved LAN policy.
- Inactive device is rejected or explicitly handled.
- Session expiry has deterministic recovery.
- Concurrent duplicate test passes.
- Core scan tests cover unknown, inactive, closed, outside window, present, late, duplicate, race.

### Phase 3: UI/UX fixes

1. Camera scope decision.
2. Secure-context and CDN/local-library recovery.
3. Camera preview layout at 1366x768 and phone.
4. Distinct status messages and actions.
5. Loading, empty, error, success states.
6. Accessibility: live region, focus, color-independent status.

Acceptance:
- 1366x768 terminal fits without clipped instruction/result.
- Camera preview fits target viewport.
- Status has icon + text + color.
- 419/422/500/offline have distinct actionable messages.
- Camera permission denial and CDN failure are understandable.
- Busy state cannot freeze terminal.

### Phase 4: Minimal docs

1. Update architecture with actual runtime DB and timezone.
2. Update MVP with camera scope decision.
3. Update context with actual test status.
4. Add one scan runbook with USB/camera repro and debug steps.
5. Remove false test-pass claim.

Acceptance:
- Docs match current code and current working tree.
- SQLite dev/current and MariaDB target are explicit.
- Camera scope is explicit.
- Test status is factual.
- One runbook covers exact symptom capture and log correlation.

## Explicit Remediation Priority

P0:
- Timezone.
- HTTP error semantics.
- CSRF/session recovery.
- QueryException logging/masking.
- Duplicate race status.
- Kiosk trust boundary.
- Exact scan symptom capture.

P1:
- Camera secure context/CDN/hidden container.
- API contract.
- Test coverage.
- Database docs mismatch.
- 1366x768/phone layout.

P2:
- Device policy.
- Rich diagnostics.
- Documentation cleanup.
