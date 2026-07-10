## 1. Generate SVG product images

- [x] 1.1 Create `public/uploads/products/` directory and generate 20 SVG placeholder images (one per product) with category-colored backgrounds and medical icons

## 2. Seed data update

- [x] 2.1 Update `seed.js` to set the `image` field on each product to `/uploads/products/<slug>.svg`

## 3. Update EJS views to render product images

- [x] 3.1 Update `views/index.ejs` (featured + latest cards) to show product image with box fallback
- [x] 3.2 Update `views/product.ejs` (detail page) to show product image with box fallback
- [x] 3.3 Update `views/products.ejs` (listing page) to show product image with box fallback
- [x] 3.4 Update `views/cart.ejs` to show product image with box fallback
- [x] 3.5 Update `views/account.ejs` (wishlist items) to show product image with box fallback
- [x] 3.6 Update `routes/index.js` to JOIN products for image, and `views/order-detail.ejs` to display product image with box fallback

## 4. Verify

- [x] 4.1 Re-seed database and verify images render on all pages
