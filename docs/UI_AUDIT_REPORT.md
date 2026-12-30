# Frontend UI Audit Report

Audit date: 2026-12-30

Scope: current working tree frontend UI across all Blade pages and demo pages.

References:

- Project rule: `docs/UI_GUIDE.md`
- GitHub reference: `https://github.com/emilkowalski/skills`
- Applied rubrics:
  - `emil-design-eng`: purpose, motion gate, exact timing, reduced motion
  - `apple-design`: instant response, direct manipulation, predictability
  - `ui-research`: real product states and constraints, not generic SaaS taste

Project UI guide remains higher priority for operational school UI, no gradients, no decorative motion, and green only for successful attendance.

## Executive Summary

Overall UI is coherent and operational. It follows a restrained school-system style, uses 6px radius, one accent, static CSS, tables, and clear status text.

Main risks:

1. Admin mobile/tablet navigation disappears at max-width 900.
2. Correction modal has weak keyboard/accessibility behavior.
3. Green is used for active card/student and demo active status, contrary to UI guide.
4. Terminal 1366x768 camera preview can clip because terminal overflow is hidden and desktop body has no overflow-y.
5. Demo Quick Test whitespace-only payload returns JSON 422 instead of inline UI validation.
6. Demo QR search has no no-result state.
7. Mobile admin page header/table behavior is not fully responsive.

## Severity Summary

- P1: 7 findings
- P2: 15 findings
- Positive patterns: retained across login, dashboard, attendance, students, forms, terminal, demo QR, and demo logs.

## Findings

### P1 — Admin mobile/tablet navigation disappears

Evidence:

- Sidebar in `resources/views/layouts/app.blade.php:15-47`.
- `.sidebar { display:none }` at max-width 900 in `public/css/app.css:574-575`.
- No mobile navigation replacement.

Impact:

- Tablet/mobile admin cannot navigate to dashboard, attendance, students, classes, majors, or terminal.
- User must browser back or know URLs.

Fix:

- Add mobile navigation bar/dropdown.
- Keep logout and terminal access reachable.

### P1 — Page header can overflow on narrow viewports

Evidence:

- `.page-header` flex has no `flex-wrap` in `public/css/app.css:110-120`.
- At max-width 600, only terminal CSS changes.
- Admin content padding remains 24px 28px.

Impact:

- Title and action button collide or overflow.
- Long title/action text can squeeze.

Fix:

- Wrap page header at max-width 900.
- Make actions full-width or auto.
- Reduce content padding on mobile.

### P1 — Correction modal lacks keyboard/accessibility behavior

Evidence:

- Custom modal in `resources/views/attendance/index.blade.php:167-190`.
- `public/js/app.js` opens/closes through click only.
- No focus trap, focus restore, Escape handling, or backdrop close.

Impact:

- Keyboard user can tab behind modal.
- Focus is lost or stays on opener.
- Escape does not close.
- Screen reader context is weak.

Fix:

- Use native `<dialog>` or implement focus trap/restore/Escape/backdrop.
- Focus status/select on open.
- Return focus to opener on close.

### P1 — Green used for active card/student

Evidence:

- `resources/views/students/index.blade.php:66-72` uses `badge-green` for active card.
- `resources/views/demo/qr-codes.blade.php:51-55` uses `badge-active` green.
- `public/css/demo-qr.css:31-32` defines green active badge.
- `docs/UI_GUIDE.md` says green only for successful attendance.

Impact:

- Green implies attendance success when state is merely active.
- Status meaning becomes inconsistent.

Fix:

- Active card/student: neutral blue or gray.
- Green only present/on-time attendance success.

### P1 — Quick Test whitespace-only payload returns JSON 422

Evidence:

- `app/Http/Requests/CustomQrRequest.php` uses `not_regex:/^\s*$/`.
- `failedValidation()` returns JSON 422.
- Quick Test form is GET.
- Browser `required` considers whitespace valid.

Impact:

- Whitespace-only payload opens raw JSON 422 page.
- Operator receives no inline UI guidance.

Fix:

- Add browser pattern/trim validation.
- Add inline UI error.
- Server redirect with validation errors for GET form.

### P1 — Demo QR search has no no-result state

Evidence:

- `public/js/demo-qr.js` hides matching items.
- `resources/views/demo/qr-codes.blade.php` has no no-result message.

Impact:

- Search with no match leaves blank grid.
- User does not know whether data is empty or search failed.

Fix:

- Show “Tidak ada QR cocok”.
- Show match count.

### P1 — Terminal camera preview clip risk at 1366x768

Evidence:

- Terminal fixed viewport, overflow hidden in `public/css/app.css:427-463`.
- Desktop body has no overflow-y.
- Camera reader min-height 280 in `public/css/app.css:475-490`.
- Ready state includes icon, instruction, controls, status, message, preview.

Impact:

- Html5Qrcode dashboard/video can exceed available height.
- Preview/result can clip at 1366x768.

Fix:

- Desktop body overflow-y:auto.
- Camera reader max-height.
- Compact camera mode at 1366x768.
- Keep instruction/result dominant.

## Page Findings

### Login

Positive:

- Centered 380px login box.
- Clear title/subtitle.
- 6px radius.
- Error below fields.
- Remember checkbox.
- Full-width primary button.
- No gradient or decorative card spam.

P2 — Autofill hints missing:

- Email input lacks `autocomplete="email"`.
- Password input lacks `autocomplete="current-password"`.
- Fix: add those attributes.

Screenshot observation:

- Email value “sa” and right red icon cannot be confirmed as app bug.
- Possible causes: typed value, browser autofill, password manager, extension icon.
- Login Blade has no app icon at email right.
- Exact browser/device/repro is required.

### Dashboard

Positive:

- Exactly 4 summary cards.
- Present green, late red, absent gray.
- Recent scan table.
- Empty state explains terminal link.
- Header simple.
- Sidebar 240px.

P2 — Recent table mobile:

- 6-column table relies on horizontal scroll.
- No visible scroll cue.
- Fix: add mobile scroll hint and sticky identity column.

### Attendance Daily

Positive:

- Session open/closed panel.
- Window and late threshold visible.
- Close session confirm.
- Filters wrap.
- 3 summary cards.
- Table and pagination.
- Correction modal.
- Absent-by-class list.
- Empty state terminal action.

P1 — Correction modal accessibility: described above.

P2 — Corrected reason hidden:

- Reason only appears in badge title.
- Touch/mobile cannot see reason.
- Fix: show reason in modal/detail.

P2 — Absent list can become huge:

- All absent students rendered by class.
- Fix: paginate or collapsible class groups.

### Students Index

Positive:

- Search/filter toolbar.
- Reset link.
- 8-column table.
- Empty state.
- Pagination.
- Edit icon title.
- Active/inactive text.

P1 — Green active card: described above.

P2 — Table mobile:

- Horizontal scroll no cue.
- Fix: scroll hint/sticky identity.

### Students Form

Positive:

- Dedicated page for long form.
- 560px form.
- Field errors.
- File hint.
- Active checkbox.
- Card actions separated.
- Replace/disable/delete confirms.
- History table.
- Empty card action.

P1 — Card identifier overflow:

- `<code>` identifier in paragraph has no wrap rule.
- 36-character identifier can overflow narrow panel.
- Fix: `overflow-wrap:anywhere`.

P2 — New photo preview missing:

- File input cannot show chosen image before save.
- Fix: client preview.

P2 — History code overflow:

- History table identifier can widen/overflow.
- Fix: wrap code and allow table horizontal scroll.

### Student Card Print

Positive:

- 320px card sheet.
- QR 220px.
- Student name/NIS/class.
- Print button.
- Print CSS hides controls.
- Guest layout no sidebar.

P2 — Radius 10:

- Card sheet radius 10, UI guide default 6.
- Fix: radius 6.

P2 — Identifier not printed:

- Operator cannot manually confirm exact identifier.
- Fix: optional identifier text for demo/testing.

### Majors / Classes Index

Positive:

- Clear page header.
- Count columns.
- Edit/delete icon.
- Delete confirm.
- Empty state next action.
- Table.
- No unnecessary cards.

P2 — Delete confirm generic:

- Does not mention dependent classes/students.
- Fix: confirm cascade/restricted impact.

### Majors / Classes Form

Positive:

- Dedicated form page.
- 480px width.
- Required fields.
- Errors.
- Save/cancel.
- Class form empty state if no major.

P2 — No format helper:

- Code/name format not explained.
- Fix: short helper text.

### Terminal

Positive:

- USB HID and camera POST same endpoint.
- Local vendor html5-qrcode + CDN fallback.
- Secure-context check.
- Camera status explicit.
- Status text plus color.
- USB editable target guard.
- Printable ASCII buffer.
- CR/Enter support.
- 4-second reset.
- Present green, late red, duplicate yellow.
- Result photo 320x380.
- Instruction dominant.

P1 — Camera preview clip risk: described above.

P1 — 320px top row overflow:

- School, demo links, clock in flex row.
- At max-width 600, only padding/font changes.
- No flex-wrap.
- Fix: wrap demo links below school or compact menu.

P2 — Camera status “Idle” English:

- Mixed Indonesian/English UI.
- Fix: use “Siap”.

P2 — Demo links on terminal:

- Demo links are useful for demo only.
- Production should hide/disable.

### Demo QR Codes

Positive:

- Header navigation.
- Search.
- Quick Test form.
- 3-column grid.
- QR 240px.
- Active/inactive text.
- Perbesar.
- Copy identifier.
- Native dialog.
- Copy status live region.
- Print CSS.
- Responsive 2/1 column.

P1 — Green active status: described above.

P1 — Whitespace-only Quick Test: described above.

P2 — Search no result: described above.

P2 — QR item card repetition:

- Every item is bordered card.
- UI guide says do not wrap every section in card.
- Fix: keep grid separation, reduce card treatment.

### Demo QR Custom

Positive:

- Exact payload visible.
- QR 420px.
- Perbesar native dialog.
- Navigation.

P1 — Validation JSON: same as Quick Test.

P2 — No copy payload:

- Fix: add copy payload button.

P2 — No print:

- Fix: add print button.

### Demo Logs

Positive:

- Today date WIB.
- Navigation.
- Table horizontal.
- Student/card/device/status.
- Time converted Asia/Jakarta.

P2 — Empty state lacks next action:

- Plain paragraph.
- Fix: “Belum ada scan. Buka terminal atau demo QR.”

P2 — Raw status:

- Outputs `present`/`late`.
- Fix: “Tepat Waktu” / “Terlambat”.

P2 — No pagination:

- Many records today can make page huge.
- Fix: paginate or limit.

## Global Responsive Findings

### P1 — Admin mobile navigation

Described above.

### P2 — Table horizontal scroll cue missing

- `.table-wrap` overflow-x:auto.
- No visible cue.
- Fix: add “Geser tabel” hint and sticky identity.

### P2 — Long code overflow

- Identifier/code elements need `overflow-wrap:anywhere`.
- Fix: global `code` wrapping where appropriate.

## Open Questions

- Screenshot browser/version and password manager extension?
- Email “sa” typed, autofilled, or pasted?
- Actual viewport 1366x768 or screenshot 1366x768?
- Mobile admin target: 375px, 390px, tablet 768px?
- Camera preview target: 1366x768 and phone?
- Demo pages production or demo-only?
- Green active card should neutral blue or gray?
- Production print card identifier should show or hide?
- Long absent list expected school size?
- Login autofill behavior on Chrome/Edge?

## No Changes

No source, config, database, or docs modified during audit.
