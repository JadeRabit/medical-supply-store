## ADDED Requirements

### Requirement: Manage addresses
The system SHALL allow users to add, edit, delete, and set a default shipping address. Addresses SHALL be stored in the `addresses` table with fields: label, street, city, state, zip, country.

#### Scenario: Add a new address
- **WHEN** a user fills in the address form with all required fields and submits
- **THEN** the system SHALL insert a new row in the `addresses` table and display the new address in the list

#### Scenario: Set default address
- **WHEN** a user clicks "Set as Default" on an address
- **THEN** the system SHALL set `is_default = 0` for all other addresses of that user, then set `is_default = 1` for the selected address

#### Scenario: Delete an address
- **WHEN** a user clicks "Delete" on an address
- **THEN** the system SHALL remove the address row from the database

#### Scenario: Default address shown first
- **WHEN** a user views their address list
- **THEN** the default address SHALL appear first, followed by other addresses sorted by creation date descending
