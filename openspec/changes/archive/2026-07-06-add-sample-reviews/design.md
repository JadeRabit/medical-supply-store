## Context

The seed.js file currently creates 2 users (admin + customer) and 20 products but no reviews. A prior change added the `landingReviews` query and "What Our Customers Say" UI section, but there's no seed data to populate it.

## Goals / Non-Goals

**Goals:**
- Add 3 more sample users for reviewer name variety
- Add 10+ reviews with realistic comments across multiple products
- Reviews include a mix of 3-5 star ratings

**Non-Goals:**
- No UI changes
- No backend logic changes
- No schema changes

## Decisions

1. **Use product slug lookups** – Instead of hardcoding product IDs, query by slug from the already-seeded products. This keeps the seed robust against product order changes.
2. **Varied timestamps** – Use `DATE_SUB(NOW(), INTERVAL ... DAY)` to create realistic spread across the past month.
