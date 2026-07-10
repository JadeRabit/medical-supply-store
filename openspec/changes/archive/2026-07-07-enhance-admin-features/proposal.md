## Why

The admin panel needs several quality-of-life improvements: order approval workflow is missing dedicated Approve/Reject actions, lot tracking lacks edit/delete/status updates, page analytics only tracks the homepage, and settings only has 3 fields. These gaps make daily admin operations harder than necessary for a medical supply store.

## What Changes

- **Order approval**: Add Approve/Reject buttons for pending orders, add Processing filter tab, show payment_status and payment_method in order list and detail
- **Lot tracking**: Add edit/delete actions, manual status update dropdown, expiration alerts (orange for expiring soon, red for expired), sidebar nav link
- **Page analytics**: Track all front-end pages (products, cart, checkout, account, etc.), add unique visitors stat, more stat cards, referrer tracking
- **Settings**: Expand from 3 to 10+ settings (store_name, store_email, currency, etc.), dynamic save loop, add success flash message

## Capabilities

### New Capabilities
- `order-approval-workflow`: Dedicated Approve/Reject actions for orders plus Processing filter tab and payment info display
- `lot-tracking-enhancements`: Edit/delete lots, manual status transitions, expiration date alerts
- `page-analytics-enhancements`: Track all front-end pages, unique visitors, more stat cards
- `settings-enhancements`: Expand settings to 10+ fields with dynamic save and flash messages

### Modified Capabilities

<!-- No existing specs are being modified -->

## Impact

- `routes/admin.js`: New Approve/Reject endpoints, lot edit/delete routes, dynamic settings save
- `views/admin/orders.ejs`: Processing filter tab, payment_status column
- `views/admin/order-detail.ejs`: Approve/Reject buttons, payment_info display
- `views/admin/lots.ejs`: Edit/delete icons, status dropdown, expiration highlights
- `views/admin/page-analytics.ejs`: Additional stat cards
- `views/admin/settings.ejs`: 10+ settings fields
- `views/admin/sidebar.ejs`: Lot Tracking link
- `routes/index.js` + other front-end routes: Page visit tracking inserts
- `database.js`: New `order_status_log` table if needed
