## 1. Database

- [x] 1.1 Add `addresses` table creation to `database.js`
- [ ] 1.2 Update session middleware in `server.js` to pass activity feed data to templates (handled in route)

## 2. Account Dashboard Layout

- [x] 2.1 Rewrite `views/account.ejs` with dashboard header, stat cards, and tab navigation
- [x] 2.2 Add recent activity feed to the dashboard (query orders/reviews/wishlist with UNION)
- [x] 2.3 Implement client-side tab switching (show/hide sections, no page reload)
- [x] 2.4 Update `routes/index.js` GET `/account` to pass dashboard stats and activity data

## 3. Profile Management

- [x] 3.1 Add profile edit form to account.ejs (Profile tab section)
- [x] 3.2 Add POST `/account/profile` route in `routes/index.js`
- [x] 3.3 Add password change form to account.ejs (Profile tab section)
- [x] 3.4 Add POST `/account/password` route in `routes/index.js`

## 4. Address Book

- [x] 4.1 Add address list UI to account.ejs (Addresses tab section)
- [x] 4.2 Add address add/edit form (modal or inline)
- [x] 4.3 Add POST `/account/addresses` route for creating addresses
- [x] 4.4 Add POST `/account/addresses/:id` route for updating addresses
- [x] 4.5 Add POST `/account/addresses/:id/delete` route
- [x] 4.6 Add POST `/account/addresses/:id/default` route

## 5. Order History Enhancement

- [x] 5.1 Redesign order list with item count and status badges
- [x] 5.2 Add order detail page at `/account/orders/:id` with visual status timeline
- [x] 5.3 Add reorder functionality via GET `/api/reorder/:orderId`

## 6. Wishlist Redesign

- [x] 6.1 Redesign wishlist display with product images, prices, and add-to-cart buttons
- [x] 6.2 Update wishlist API to return full product data (already partially done)
