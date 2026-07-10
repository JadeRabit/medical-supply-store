## Context

The landing page (`views/index.ejs`) renders featured and latest product cards but lacks wishlist buttons. The product detail page already has a working `toggleWishlist()` JS function and API endpoints (`POST /api/wishlist/add`, `POST /api/wishlist/remove`). Reviews exist in the database with `reviews` table (rating, comment, user_id, product_id) but are only shown on individual product pages.

## Goals / Non-Goals

**Goals:**
- Add wishlist heart button on each product card in "Best Selling Products" and "New Arrivals" sections
- Add a "What Our Customers Say" section on the landing page showing random reviews
- Reuse existing `toggleWishlist()` pattern and API endpoints

**Non-Goals:**
- No new database tables or schema migrations
- No changes to the product detail page wishlist or review functionality
- No admin panel changes

## Decisions

1. **Server-side rendered reviews** – Reviews are fetched in the landing page route (`routes/index.js`) via SQL query and passed to the EJS template. This avoids an extra client-side fetch and keeps the landing page fast. The query joins `reviews`, `users`, and `products` to show reviewer name, rating, comment, and product name.
2. **Reuse existing wishlist JS** – The `toggleWishlist(productId)` function from `header.ejs` already exists. Product cards will call the same function. For logged-out users, the wishlist button will redirect to login (matching the `addToCart` pattern).
3. **Random sort** – Reviews are selected with `ORDER BY RAND() LIMIT 4` to show different content on each page load, increasing perceived freshness.

## Risks / Trade-offs

- `ORDER BY RAND()` can be slow on very large review tables → Mitigation: limit to 4 rows, add index on `created_at`
- If no reviews exist yet, the section is hidden entirely → Graceful fallback
- Wishlist state (heart filled/empty) is not pre-rendered per user on landing page → Acceptable: initial state is empty heart; user can toggle on click
