## ADDED Requirements

### Requirement: Admin can add tracking events
The system SHALL allow an admin to add tracking events to an order. Each event SHALL include carrier name, tracking number, status (pending, picked up, in_transit, out_for_delivery, delivered, failed), optional location and description, and optional ETA.

#### Scenario: Admin adds first tracking event
- **WHEN** an admin fills the tracking form on an order and submits
- **THEN** the system SHALL save the tracking event to `tracking_events` and update the order status to "shipped" if not already

#### Scenario: Admin adds subsequent tracking milestone
- **WHEN** an admin adds another tracking event to an already-tracked order
- **THEN** the system SHALL insert a new row in `tracking_events` with the latest status and timestamp

### Requirement: Customer sees tracking timeline
The system SHALL display all tracking events for an order on the order detail page, ordered by date ascending, as a visual timeline.

#### Scenario: Order detail shows tracking
- **WHEN** a customer views their order detail at `/account/orders/:id`
- **THEN** the system SHALL display all tracking events as a vertical timeline with status icons (green check for completed, blue circle for current, gray for pending)

### Requirement: Real-time tracking notifications
The system SHALL emit a Socket.io `tracking-update` event to the admin room and the order's customer when a new tracking event is added.

#### Scenario: Admin gets real-time notification
- **WHEN** an admin adds a tracking event
- **THEN** the system SHALL emit a Socket.io event to the 'admin' room with order number and new status
