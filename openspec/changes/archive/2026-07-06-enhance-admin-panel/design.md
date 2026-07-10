## Context

The admin panel already handles products, orders, coupons, banners (create/delete only), reviews (view/delete only), inventory, and users. Missing: category management, banner editing, store settings, review flagging, page analytics, and wishlist insights.

## Goals / Non-Goals

**Goals:**
- Full CRUD for categories (admin routes + views)
- Banner edit route + image upload in the banner form
- Store settings page (shipping threshold, shipping cost, tax rate) persisted in DB
- Flag/unflag toggle on admin reviews page
- Page visit analytics view
- Wishlist insights view (top wishlisted products)

**Non-Goals:**
- No email notification system
- No bulk product import/export
- No full audit logging
- No refund/return workflow

## Decisions

1. **Settings table** — Simple `settings` table with `key` and `value` columns. This avoids schema migrations for each new setting. Defaults seeded in `seed.js`.
2. **Cart reads settings** — Update checkout to read shipping/tax from settings table; fall back to current hardcoded values if settings row missing.
3. **Review flagging** — Toggle via a single endpoint that flips the flag state (insert/delete in `review_flags` table). No multi-flag support needed.
4. **Page analytics** — Aggregate `page_visits` table by page path and date. Simple leaderboard showing top pages, daily visit counts. No chart libraries needed — use CSS bars.
5. **Wishlist insights** — Query `wishlist` with JOIN on `products` to show product name + wishlist count, ordered by count DESC.

## Risks / Trade-offs

- Settings table approach is simple but lacks type validation (all stored as strings)
- Cart changes affect customer checkout flow — must test thoroughly
- Page visit analytics may be slow on large datasets without indexes
