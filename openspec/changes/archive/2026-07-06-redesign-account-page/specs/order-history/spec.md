## ADDED Requirements

### Requirement: Order list with status
The system SHALL display the user's orders in a list, each showing: order number, date, total, status badge, item count, and a link to view details.

#### Scenario: Order list shows all orders
- **WHEN** a user views the Orders tab
- **THEN** the system SHALL display all their orders sorted by date descending, with status badges colored by status (green=delivered, blue=shipped, yellow=pending, red=cancelled)

### Requirement: Order detail view
The system SHALL display a detailed view of a single order at `/account/orders/:id`, showing: order number, date, status timeline, payment method, shipping address, all line items with name/price/qty/total, and order totals (subtotal, shipping, tax, total).

#### Scenario: Order detail shows items and timeline
- **WHEN** a user clicks an order from the list
- **THEN** the system SHALL display the full order detail including all line items, a visual status timeline (pending → processing → shipped → delivered), and order totals

### Requirement: Reorder from past orders
The system SHALL allow users to reorder all items from a past order. Clicking "Reorder" SHALL add each item from the order to the current cart session.

#### Scenario: Reorder adds items to cart
- **WHEN** a user clicks "Reorder" on a past order
- **THEN** the system SHALL add all items from that order to the user's cart and update the cart count in the header

#### Scenario: Reorder with out-of-stock items
- **WHEN** a user clicks "Reorder" and some items are out of stock
- **THEN** the system SHALL skip out-of-stock items, add available items to cart, and display a message indicating which items could not be added
