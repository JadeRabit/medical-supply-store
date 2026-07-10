## Why

The current account page is a bare minimum listing of orders and a static profile display. Users can't edit their profile, manage addresses, track orders visually, or interact with their wishlist meaningfully. For a medical supply store where repeat orders and account management are critical, the account page needs to be a proper dashboard.

## What Changes

- Redesign account page from single-column layout to a full dashboard with stats cards, quick actions, and tabbed sections
- Add editable profile form (name, email, phone, address)
- Add password change capability
- Add address book with multiple shipping addresses stored in a new table
- Redesign orders tab with item details, status timeline, and reorder button
- Redesign wishlist tab with product images, prices, and add-to-cart from wishlist
- Add order detail view accessible from the account page
- Add recent activity feed (last 5 orders, reviews, wishlist additions)

## Capabilities

### New Capabilities
- `account-dashboard`: Account overview with stats cards, quick actions, and activity feed
- `profile-management`: Edit name, email, phone, address, and change password
- `address-book`: Manage multiple shipping addresses with set-default
- `order-history`: Order list with item details, status timeline, and reorder

### Modified Capabilities

*(none — no existing specs)*

## Impact

- `views/account.ejs` — complete rewrite
- `routes/index.js` — new GET/POST routes for profile update, password change, address CRUD
- `routes/api.js` — new endpoint for reorder from past orders
- `database.js` — new `addresses` table, migration for existing user address data
