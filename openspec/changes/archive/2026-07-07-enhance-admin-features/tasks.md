## 1. Order Approval Workflow

- [x] 1.1 Add Approve/Reject actions: update `POST /orders/status/:id` to accept action param, add Approve/Reject buttons to `order-detail.ejs`
- [x] 1.2 Add "Processing" filter tab to `views/admin/orders.ejs`
- [x] 1.3 Add `payment_method` and `payment_status` columns to orders list table and order detail page

## 2. Lot Tracking Enhancements

- [x] 2.1 Add edit/delete routes for lots in `routes/admin.js`
- [x] 2.2 Add edit icon (pre-fills modal) and delete icon with confirmation to `views/admin/lots.ejs`
- [x] 2.3 Add inline status dropdown (`available`/`allocated`/`shipped`) to lot table rows with POST update
- [x] 2.4 Add expiration date highlighting (orange within 30 days, red if expired) to `views/admin/lots.ejs`
- [x] 2.5 Add "Lot Tracking" navigation link to `views/admin/sidebar.ejs`

## 3. Page Analytics Enhancements

- [x] 3.1 Create tracking middleware and apply to all front-end routes (products, cart, checkout, account, etc.)
- [x] 3.2 Update `page_visits` insert to capture `user_agent` and `referrer`
- [x] 3.3 Add unique visitors stat card and additional metrics to page-analytics route and view

## 4. Settings Enhancements

- [x] 4.1 Add new settings fields to `views/admin/settings.ejs` (store_name, store_email, currency_code, currency_symbol, order_prefix, low_stock_threshold, min_order_amount, enable_registration)
- [x] 4.2 Refactor settings POST route to use dynamic key/value loop with key whitelist
- [x] 4.3 Add success flash message query param (`?saved=1`) on settings save redirect
- [x] 4.4 Read `tax_rate` setting in `routes/cart.js` checkout and calculate `orders.tax`
