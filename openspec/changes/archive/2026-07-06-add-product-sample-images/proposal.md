## Why

Product cards across the store show a generic box icon instead of product images, making the store look unfinished. Adding sample SVG placeholder images with medical-themed icons per category improves visual appeal and demonstrates the image rendering pipeline.

## What Changes

- Generate SVG placeholder images for all 20 seed products in `public/uploads/products/`
- Update `seed.js` to set the `image` field on each product to the corresponding SVG path
- Update EJS views (`index.ejs`, `product.ejs`, `products.ejs`, `cart.ejs`, `account.ejs`, `order-detail.ejs`) to render `product.image` when available, falling back to the box icon

## Capabilities

### New Capabilities
- `product-images`: Display product images throughout the store

### Modified Capabilities
- *(No existing spec-level requirements are changing)*

## Impact

- **public/uploads/products/** – New directory with SVG image files named by product slug
- **seed.js** – Add `image` field to each product entry
- **views/index.ejs** – Show image in featured and latest product cards
- **views/product.ejs** – Show image on product detail page
- **views/products.ejs** – Show image in product listing
- **views/cart.ejs** – Show image in cart items
- **views/account.ejs** – Show image in wishlist items
- **views/order-detail.ejs** – Show image in order items
