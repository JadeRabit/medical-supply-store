## Why

The landing page currently lacks engagement features that encourage user interaction and build social proof. Adding wishlist buttons on product cards lets users save items for later directly from the homepage, and displaying random customer reviews builds trust by showcasing real user experiences.

## What Changes

- Add wishlist toggle button (heart icon) on each product card in "Best Selling Products" and "New Arrivals" sections on the landing page
- Add a "Customer Reviews" section on the landing page that displays random reviews from across the store
- Backend: add API endpoint to fetch random reviews with user and product info
- Backend: pass random reviews data to the landing page route

## Capabilities

### New Capabilities
- `landing-reviews`: Display random customer reviews on the landing page for social proof

### Modified Capabilities
*(No existing spec-level requirements are changing)*

## Impact

- **views/index.ejs** – Add wishlist button to featured and latest product cards; add random reviews section
- **routes/index.js** – Query random reviews with user names and product info; pass to template
- **routes/api.js** – May add a dedicated endpoint for fetching random reviews if client-side loading is preferred
- **database.js** – No schema changes needed (reviews and users tables already exist)
