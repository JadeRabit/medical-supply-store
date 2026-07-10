## Context

The account page currently shows a static profile readout and a flat list of orders. Users must navigate to `/products` to reorder items, cannot edit personal details, and have no way to manage multiple shipping addresses. The page uses a 4-column grid with a sidebar nav and content area — functional but not user-friendly for repeat customers.

## Goals / Non-Goals

**Goals:**
- Replace the account page with a dashboard layout showing key stats at a glance
- Allow users to edit their profile (name, email, phone, address) inline
- Allow users to change their password (requires current password verification)
- Add an address book with CRUD and default-address selection
- Display orders with item-level detail, a visual status timeline, and a one-click reorder
- Show wishlist items with product images, prices, and add-to-cart button
- Add a recent activity feed (last 5 actions across orders, reviews, wishlist)
- Keep the existing route structure intact; extend rather than break

**Non-Goals:**
- Not redesigning the auth/login/register flow
- Not changing the admin panel
- Not adding payment method management
- Not adding order cancellation or return requests (future work)

## Decisions

- **Tab-based SPA-like navigation**: Use client-side tab switching (show/hide sections) rather than server-side redirects with `?tab=` query params. Smoother UX, fewer page reloads.
- **Addresses stored in a separate table**: New `addresses` table with FK to `users` rather than JSON column. Enables proper queries, defaults, and future features like per-order address selection.
- **Profile form submits via POST to new `/account/profile` route**: Server-side form post with session flash messages. Simple, works without JS, follows existing patterns in the codebase.
- **Password change requires current password**: Server validates current password via bcrypt before accepting new one. Standard security practice.
- **Reorder creates a new cart session entry**: `/api/reorder/:orderId` endpoint pushes items into `req.session.cart` and returns cart count. Does NOT place the order automatically.
- **Activity feed derived from existing tables**: Query `orders`, `reviews`, and `wishlist` tables with UNION + LIMIT. No new activity logging table needed.
- **Tailwind CSS styling**: Matches existing design system (blue gradients, rounded cards, shadows).

## Design Layout

```
┌──────────────────────────────────────────────────────┐
│  Welcome back, [Name]                    [Logout]    │
├──────┬──────┬──────┬──────┐                           │
│📦    │⭐    │❤️    │📍    │                           │
│Orders│Wish- │Re-   │Addr- │  <- stat cards            │
│  12  │list  │views │esses │                           │
│      │  5   │  3   │  2   │                           │
├──────┴──────┴──────┴──────┤                           │
│  [Profile] [Orders] [Wishlist] [Addresses]            │
├────────────────────────────┤                           │
│                            │                           │
│  TAB CONTENT AREA          │                           │
│                            │                           │
│  Profile: editable form    │                           │
│  Orders: items + timeline  │                           │
│  Wishlist: product cards   │                           │
│  Addresses: card grid      │                           │
│                            │                           │
│  Right sidebar:            │                           │
│  Recent Activity feed      │                           │
│                            │                           │
└────────────────────────────┘                           │
```

## Routes

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/account` | Dashboard with all tabs (rewritten) |
| POST | `/account/profile` | Update name, email, phone, address |
| POST | `/account/password` | Change password |
| GET | `/account/orders/:id` | Order detail page |
| POST | `/account/addresses` | Add new address |
| POST | `/account/addresses/:id` | Update address |
| POST | `/account/addresses/:id/delete` | Delete address |
| POST | `/account/addresses/:id/default` | Set default address |
| GET | `/api/reorder/:orderId` | Add order items to cart |

## Database

```sql
CREATE TABLE IF NOT EXISTS addresses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  label VARCHAR(100) DEFAULT 'Home',
  street VARCHAR(255) NOT NULL,
  city VARCHAR(100) NOT NULL,
  state VARCHAR(100) NOT NULL,
  zip VARCHAR(20) NOT NULL,
  country VARCHAR(100) DEFAULT 'US',
  is_default TINYINT DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);
```

Existing `users.address` column retained; new profile form writes to it.

## Risks / Trade-offs

| Risk | Mitigation |
|------|------------|
| Email change could orphan social login accounts | Allow email change but warn user; keep old email as secondary identifier |
| Address table growth for power users | Unlikely to be a problem — addresses are small records |
| Session cart merge on reorder could conflict with existing cart | Clear existing cart before adding reorder items, or append. Decision: append with a toast notice |
