## Why

The admin sidebar links to Categories, Settings, Page Analytics, and Wishlist Insights pages that return 404 errors when accessed. The routes and views exist in the codebase but are unreachable because the server needs to be restarted after adding new routes, and there may be missing route registrations.

## What Changes

- Verify and fix all admin route registrations for `/categories`, `/settings`, `/page-analytics`, and `/wishlist-insights`
- Verify all EJS views render without reference errors
- Add proper error handling to admin routes so errors surface as 500s with clear messages instead of silent failures
- Ensure the server auto-restarts in development when routes change (nodemon)

## Capabilities

### New Capabilities
- `admin-route-reliability`: Ensure all admin panel routes are properly registered, render correctly, and surface clear errors instead of 404s or silent failures

### Modified Capabilities

<!-- No existing specs are being modified -->

## Impact

- `routes/admin.js`: Fix any broken route registrations for the four listed pages
- `views/admin/categories.ejs`, `settings.ejs`, `page-analytics.ejs`, `wishlist-insights.ejs`: Fix any EJS reference errors
- `views/admin/lots.ejs`: Fix pre-existing `successMsg is not defined` error (identified in logs)
- `package.json`: Add `nodemon` dev dependency and `dev` script for auto-restart on changes
