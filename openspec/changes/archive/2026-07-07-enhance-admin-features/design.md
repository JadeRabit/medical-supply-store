## Context

The admin panel has four underdeveloped features identified during the `enhance-admin-panel` work: orders lack approval actions, lot tracking lacks edit/delete/status controls, page analytics only tracks the homepage, and settings has only 3 hardcoded fields. These were identified as gaps after the initial admin panel enhancements.

## Goals / Non-Goals

**Goals:**
- Order approval: dedicated Approve/Reject workflow, Processing filter, payment info display
- Lot tracking: edit/delete, manual status change, expiration alerts, sidebar nav
- Page analytics: track all front-end pages, unique visitor count, more stat cards
- Settings: expand to 10+ fields, dynamic save loop, success flash message

**Non-Goals:**
- No email notifications (would require nodemailer setup — separate change)
- No audit log table (status changes use existing infrastructure)
- No Chart.js integration for analytics (keep hand-rolled bars for now)
- No full settings schema validation system

## Decisions

| Decision | Choice | Rationale |
|---|---|---|
| Order status updates | Use single generic endpoint with action param (`?action=approve`) | Simpler than creating separate POST routes per action. Reuses existing `POST /orders/status/:id`. |
| Lot edit form | Reuse Add Lot modal with pre-filled fields | Avoids creating a separate edit page. Same form, different submit target. |
| Lot status dropdown | Inline `<select>` in table row with save button | Faster than edit modal for quick status changes. |
| Expiration alerts | CSS classes only (no DB queries for "expired" status) | Orange bg if expiring within 30 days, red if expired. Checked at render time. |
| Page tracking | Middleware function on all front-end routes | Centralizes insert logic, ensures consistent data. |
| Settings save | Dynamic key/value loop over `req.body` | DRY — no need to hardcode each field. Validates known keys against a whitelist. |
| Flash messages | Query param on redirect (`?saved=1`) | Simplest approach without sessions. View checks `req.query.saved` and shows message. |

## Risks / Trade-offs

| Risk | Mitigation |
|---|---|
| Order approve/reject without confirmation could cause mistakes | Add `onsubmit="return confirm(...)"` on the form |
| Lot status dropdown could be changed accidentally | Add confirmation dialog |
| Page tracking middleware could slow down front-end if DB is slow | Use fire-and-forget (no `await` on insert) |
| Dynamic settings loop could save malicious keys | Whitelist known setting keys before insert |
