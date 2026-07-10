## Why

Medical supply orders require end-to-end traceability — from warehouse bin to patient delivery. Currently, the store has no shipment tracking, no inventory movement logs, and no lot/serial number tracking for medical compliance. For a medical supply business, these are table-stakes features.

## What Changes

- Add shipment tracking with carrier, tracking number, status updates, and delivery ETA
- Add inventory tracking with stock movement logs (inbound, outbound, adjustments, returns), bin locations, and reorder point configuration
- Add lot/serial number tracking on products that require it (prescription items, controlled supplies)
- Add tracking info display on order detail page for customers
- Add inventory management UI in admin panel

## Capabilities

### New Capabilities
- `shipment-tracking`: Carrier, tracking number, status milestones, ETA, delivery notifications via Socket.io
- `inventory-logging`: Stock movement journal, bin locations, reorder points, inventory adjustments
- `lot-tracking`: Lot and serial number assignment per product, traceability per order item

### Modified Capabilities
- `order-history`: Add tracking info and lot numbers to order detail views

## Impact

- `database.js` — 3 new tables (tracking_events, inventory_log, lot_items)
- `routes/admin.js` — new inventory management pages
- `views/order-detail.ejs` — add tracking timeline and lot info
- `routes/api.js` — endpoints for inventory movements
- `routes/cart.js` — lot assignment during checkout for prescription items
