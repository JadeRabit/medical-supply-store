## 1. Database

- [x] 1.1 Add `tracking_events` table creation to `database.js`
- [x] 1.2 Add `inventory_log` table creation to `database.js`
- [x] 1.3 Add `lot_items` table creation to `database.js`
- [x] 1.4 Add `reorder_point` and `bin_location` columns to products table

## 2. Shipment Tracking

- [x] 2.1 Add POST `/admin/orders/:id/tracking` route in `admin.js`
- [x] 2.2 Add tracking form UI to admin order detail page
- [x] 2.3 Emit Socket.io `tracking-update` event when tracking is added
- [x] 2.4 Add tracking timeline to customer order detail view (order-detail.ejs)
- [x] 2.5 Add GET `/api/tracking/:orderId` endpoint for fetching tracking events

## 3. Inventory Logging

- [x] 3.1 Log stock movements during checkout (outbound) in `cart.js`
- [x] 3.2 Create admin inventory dashboard at GET `/admin/inventory`
- [x] 3.3 Add POST `/admin/inventory/adjust/:id` for manual stock adjustments
- [x] 3.4 Add low stock warnings to admin dashboard based on reorder_point
- [x] 3.5 Display bin locations in product list and inventory views

## 4. Lot Tracking

- [x] 4.1 Add lot management UI to admin panel at `/admin/inventory/lots`
- [x] 4.2 Add POST `/admin/lots` route for creating lot entries
- [x] 4.3 Implement lot allocation during checkout for prescription products
- [x] 4.4 Add traceability search by lot number in admin panel
- [x] 4.5 Display lot/serial info on order detail view
