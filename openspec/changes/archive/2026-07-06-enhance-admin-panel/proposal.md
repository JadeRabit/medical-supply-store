## Why

The admin panel has several gaps that hurt usability: categories can't be managed from the UI, banners can't be edited, store settings are hardcoded, and existing data (review flags, page visits, wishlists) isn't surfaced. Fixing these makes the admin panel fully functional.

## What Changes

### Big Gaps
- **Category CRUD** — Add admin routes and views to create, edit, delete categories
- **Banner editing** — Add edit route & view for banners; fix the add form to include image upload
- **Settings page** — Add admin page to configure shipping threshold, shipping cost, and tax rate, persisted in a new `settings` table

### Unfinished Features
- **Review flagging** — Add flag/unflag toggle for reviews in the admin reviews panel
- **Page visit analytics** — Add an admin analytics view showing page visit stats (views by page, daily trends)
- **Wishlist insights** — Add a wishlist analytics view showing most wishlisted products

## Capabilities

### New Capabilities
- `admin-category-crud`: Admin can create, edit, and delete product categories
- `admin-banner-edit`: Admin can edit existing banners and upload images when creating
- `admin-store-settings`: Admin can configure shipping and tax settings via UI
- `admin-review-flagging`: Admin can flag and unflag reviews
- `admin-page-analytics`: Admin can view page visit statistics
- `admin-wishlist-insights`: Admin can view most wishlisted products

### Modified Capabilities
*(No existing spec-level requirements are changing)*

## Impact

- **routes/admin.js** — Add routes for categories CRUD, banner edit, settings, page analytics, wishlist insights, review flagging
- **views/admin/** — Add new views: `categories.ejs`, `category-form.ejs`, `banner-form.ejs` (fix existing), `settings.ejs`, `page-analytics.ejs`, `wishlist-insights.ejs`; update `reviews.ejs` with flag toggle, `sidebar.ejs` with nav links
- **database.js** — Add `settings` table (key/value)
- **seed.js** — Add default settings for shipping threshold, shipping cost, tax rate
- **routes/cart.js** — Read shipping/tax config from settings table instead of hardcoded values
