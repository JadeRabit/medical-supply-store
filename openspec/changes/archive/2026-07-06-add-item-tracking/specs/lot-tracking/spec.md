## ADDED Requirements

### Requirement: Admin can add lot/serial numbers
The system SHALL allow admins to add lot numbers and serial numbers to products. Each lot entry SHALL include: product, lot number, optional serial number, optional expiration date, quantity, and status.

#### Scenario: Admin adds lot to a product
- **WHEN** an admin fills the lot form with product, lot number, quantity, and optional expiration date
- **THEN** the system SHALL insert a row in `lot_items` with status "available"

### Requirement: Lot/serial assigned during checkout for prescription items
When a product with `prescription_required = 1` is in an order, the system SHALL assign lot/serial numbers from available stock to the order items.

#### Scenario: Checkout allocates lot
- **WHEN** an order containing a prescription-required product is placed
- **THEN** the system SHALL allocate an available lot_item (status "available") to each unit, set its status to "allocated", and link it to the order_item

### Requirement: Lot traceability in admin panel
The admin panel SHALL show a traceability view where admins can search by lot number and see all orders containing that lot, or view all lots allocated to a specific order.

#### Scenario: Lot traceability search
- **WHEN** an admin enters a lot number in the traceability search
- **THEN** the system SHALL display all orders containing that lot, with order numbers, dates, customer names, and quantities
