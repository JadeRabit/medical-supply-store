## ADDED Requirements

### Requirement: Stock movements are logged
The system SHALL log every stock change in the `inventory_log` table. Log entries SHALL record: product, user who made the change, type (inbound, outbound, adjustment, return), quantity change, stock before/after, and optional reference (order ID, notes).

#### Scenario: Order placement logs outbound movement
- **WHEN** an order is placed and stock is decremented
- **THEN** the system SHALL insert a row in `inventory_log` with type "outbound", reference_type "order", and the order ID

#### Scenario: Admin adjusts stock manually
- **WHEN** an admin submits a manual stock adjustment form
- **THEN** the system SHALL update the product's stock column and insert a row in `inventory_log` with type "adjustment" and the admin's note

### Requirement: Products have reorder points
Products SHALL have a configurable `reorder_point` field. When stock falls below this threshold, a warning SHALL appear on the admin dashboard.

#### Scenario: Low stock warning appears
- **WHEN** a product's stock is at or below its `reorder_point`
- **THEN** the admin inventory dashboard SHALL show a "Low Stock" badge on that product

### Requirement: Products have bin locations
Products SHALL have an optional `bin_location` field (e.g., "A-12-B") for warehouse organization.

#### Scenario: Admin sets bin location
- **WHEN** an admin edits a product and fills in the bin location field
- **THEN** the system SHALL save the bin location and display it in the inventory management views
