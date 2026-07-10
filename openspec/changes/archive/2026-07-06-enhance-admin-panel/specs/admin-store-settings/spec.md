## ADDED Requirements

### Requirement: Admin can configure store settings

The admin panel SHALL have a settings page where the admin can configure shipping and tax settings via UI, persisted in a `settings` database table.

#### Scenario: View settings page
- **WHEN** an admin navigates to settings
- **THEN** the current shipping threshold, shipping cost, and tax rate SHALL be displayed in a form

#### Scenario: Update settings
- **WHEN** an admin updates the settings form
- **THEN** the values SHALL be saved to the `settings` table

#### Scenario: Checkout uses settings
- **WHEN** a customer completes checkout
- **THEN** the shipping cost and tax SHALL be calculated using the values from the `settings` table, falling back to defaults if not configured
