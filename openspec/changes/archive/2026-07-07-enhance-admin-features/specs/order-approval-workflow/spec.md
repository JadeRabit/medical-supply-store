## ADDED Requirements

### Requirement: Admin can approve or reject pending orders

The system SHALL provide dedicated Approve and Reject buttons on the order detail page for orders with `pending` status.

#### Scenario: Admin approves a pending order

- **WHEN** an admin views a pending order detail page
- **THEN** the page SHALL show an "Approve" button and a "Reject" button
- **WHEN** admin clicks "Approve"
- **THEN** the order status SHALL change from `pending` to `processing`
- **THEN** admin SHALL be redirected to the order detail with a success indicator

#### Scenario: Admin rejects a pending order

- **WHEN** admin clicks "Reject" on a pending order
- **THEN** the order status SHALL change from `pending` to `cancelled`
- **THEN** admin SHALL be redirected to the order detail with a success indicator

### Requirement: Orders list has a Processing filter tab

The orders list page SHALL include a "Processing" tab to filter orders with `processing` status.

#### Scenario: Admin filters by Processing

- **WHEN** admin clicks the "Processing" tab on the orders list page
- **THEN** only orders with `processing` status SHALL be displayed

### Requirement: Orders show payment method and payment status

The orders list and order detail SHALL display the `payment_method` and `payment_status` columns.

#### Scenario: Admin views payment info on order list

- **WHEN** admin views the orders list
- **THEN** each row SHALL show the payment method and payment status

#### Scenario: Admin views payment info on order detail

- **WHEN** admin views the order detail page
- **THEN** the page SHALL display the payment method and payment status in a visible section
