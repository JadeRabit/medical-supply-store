## ADDED Requirements

### Requirement: Admin can edit and delete lots

The system SHALL provide edit and delete actions for lot items in the lot tracking table.

#### Scenario: Admin edits a lot

- **WHEN** admin clicks the edit icon on a lot row
- **THEN** the add-lot modal SHALL open with fields pre-filled with the lot's current values
- **WHEN** admin modifies fields and submits
- **THEN** the lot item SHALL be updated in the database
- **THEN** the page SHALL refresh showing updated data

#### Scenario: Admin deletes a lot

- **WHEN** admin clicks the delete icon on a lot row
- **THEN** a confirmation dialog SHALL appear
- **WHEN** admin confirms
- **THEN** the lot item SHALL be deleted from the database
- **THEN** the page SHALL refresh

### Requirement: Admin can update lot status inline

The system SHALL provide a dropdown in each lot row to change the lot's status between `available`, `allocated`, and `shipped`.

#### Scenario: Admin changes lot status

- **WHEN** admin selects a new status from the lot's inline dropdown
- **THEN** a confirmation dialog SHALL appear
- **WHEN** admin confirms
- **THEN** the lot's status SHALL be updated

### Requirement: Expiring lots are visually highlighted

The system SHALL highlight lots expiring within 30 days (orange) and expired lots (red).

#### Scenario: Lot is expiring soon

- **WHEN** a lot's expiration date is within 30 days
- **THEN** the row SHALL have an orange background or badge

#### Scenario: Lot has expired

- **WHEN** a lot's expiration date has passed
- **THEN** the row SHALL have a red background or badge

### Requirement: Sidebar has Lot Tracking link

The admin sidebar SHALL include a navigation link to `/admin/inventory/lots`.

#### Scenario: Admin navigates to lot tracking from sidebar

- **WHEN** admin opens the sidebar
- **THEN** a "Lot Tracking" link SHALL be visible under the Inventory section
- **WHEN** admin clicks it
- **THEN** the lot tracking page SHALL load
