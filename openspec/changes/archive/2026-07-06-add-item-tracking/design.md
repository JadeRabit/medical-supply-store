## Context

The store currently has basic order processing with no visibility into shipment status, no inventory movement history, and no lot/serial number tracking. For medical supplies, traceability is critical: customers need to know where their order is, admins need to audit stock changes, and lot tracking enables recalls and compliance.

## Goals / Non-Goals

**Goals:**
- Add shipment tracking with carrier, tracking number, and status milestones
- Add real-time delivery notifications via Socket.io (admin + customer)
- Add inventory movement journal logging every stock change with user attribution
- Add bin location tracking for warehouse organization
- Add reorder point configuration per product with admin alerts
- Add lot and serial number tracking for prescription-required products
- Display tracking timeline and lot info on customer order detail page
- Display inventory log and lot traceability in admin panel

**Non-Goals:**
- Not integrating with external shipping APIs (UPS/FedEx) — manual entry for now
- Not adding barcode/RFID scanning (future work)
- Not adding multi-warehouse support

## Database

```sql
-- Shipment tracking
CREATE TABLE IF NOT EXISTS tracking_events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  carrier VARCHAR(100),
  tracking_number VARCHAR(255),
  status VARCHAR(50) DEFAULT 'pending',
  location VARCHAR(255),
  description TEXT,
  eta DATE,
  event_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id)
);

-- Inventory movement log
CREATE TABLE IF NOT EXISTS inventory_log (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  user_id INT,
  type VARCHAR(50) NOT NULL,  -- inbound, outbound, adjustment, return
  quantity INT NOT NULL,
  stock_before INT NOT NULL,
  stock_after INT NOT NULL,
  reference_type VARCHAR(50),  -- order, manual, transfer
  reference_id INT,
  notes TEXT,
  bin_location VARCHAR(100),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Lot/serial tracking
CREATE TABLE IF NOT EXISTS lot_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  order_item_id INT,
  lot_number VARCHAR(100),
  serial_number VARCHAR(100),
  expiration_date DATE,
  quantity INT DEFAULT 1,
  status VARCHAR(50) DEFAULT 'available',  -- available, allocated, shipped, expired
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id),
  FOREIGN KEY (order_item_id) REFERENCES order_items(id)
);

-- Reorder points (add column to products)
-- ALTER TABLE products ADD COLUMN reorder_point INT DEFAULT 0;
-- ALTER TABLE products ADD COLUMN bin_location VARCHAR(100);
```

## Decisions

- **tracking_events table for shipment milestones**: One row per status update. Simpler than a normalized state machine. Enables a visual timeline on the order detail page.
- **inventory_log for all stock movements**: Every stock change writes a log row. The existing product stock column remains the source of truth; inventory_log is append-only audit trail.
- **lot_items linked to order_items**: Enables full traceability — given a lot number, find every order that contained it. Given an order, find every lot/serial shipped.
- **Socket.io for real-time tracking updates**: Already used for admin order notifications. Extend to emit `tracking-update` events so admin UI refreshes live.
- **Manual tracking entry in admin panel**: No external API integration for now. Admin enters carrier and tracking number when order ships.

## Routes (new/admin extensions)

| Method | Route | Purpose |
|--------|-------|---------|
| POST | `/admin/orders/:id/tracking` | Add/update tracking event |
| GET | `/admin/inventory` | Inventory dashboard with log, bin locations, low stock |
| POST | `/admin/inventory/adjust/:id` | Manual stock adjustment (with reason) |
| POST | `/admin/inventory/bulk` | Bulk bin location assignment |
| GET | `/admin/inventory/lots` | Lot/serial dashboard with traceability view |
| POST | `/admin/lots` | Add lot/serial to product |
| POST | `/api/tracking/:orderId` | Get tracking events for an order |

## Risks / Trade-offs

| Risk | Mitigation |
|------|------------|
| Lot entry is manual and error-prone | Start with prescription items only; validate format on entry |
| Inventory log grows large over time | Index by product_id + created_at; archive older than 1 year |
| Admin UI complexity increases | Group inventory features under a single "/admin/inventory" section with sub-tabs |
