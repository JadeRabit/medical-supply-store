## 1. Dev auto-restart

- [x] 1.1 Add nodemon as devDependency in `package.json`
- [x] 1.2 Add `npm run dev` script using nodemon watching routes/, views/, *.js

## 2. Error handling for admin routes

- [x] 2.1 Add asyncHandler wrapper function in `routes/admin.js`
- [x] 2.2 Wrap the four new route handlers (categories, settings, page-analytics, wishlist-insights) with asyncHandler

## 3. Fix EJS reference errors

- [x] 3.1 Fix `successMsg is not defined` in `views/admin/lots.ejs` by adding a default
- [x] 3.2 Add fallback defaults to `views/admin/categories.ejs`, `page-analytics.ejs` view variables

## 4. Verify

- [x] 4.1 Restart server and confirm all four pages return 200 (verified via curl)
- [x] 4.2 Confirm `npm run dev` starts via nodemon (npm install completed)
