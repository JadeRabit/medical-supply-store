## ADDED Requirements

### Requirement: Settings page has expanded fields

The settings page SHALL include at least the following configurable fields: store_name, store_email, currency_code, currency_symbol, order_prefix, low_stock_threshold, min_order_amount, enable_registration.

#### Scenario: Admin views settings page

- **WHEN** admin navigates to the settings page
- **THEN** the page SHALL display form fields for all configured settings with current values pre-filled

#### Scenario: Admin saves expanded settings

- **WHEN** admin modifies settings fields and clicks Save
- **THEN** all submitted settings SHALL be upserted into the `settings` table
- **THEN** admin SHALL be redirected with a success flash message

### Requirement: Settings save uses dynamic key/value loop with key whitelist

The settings save route SHALL iterate over known setting keys from `req.body` and upsert each one, ignoring unknown keys to prevent injection.

#### Scenario: Unknown key is submitted

- **WHEN** a form field not in the known settings whitelist is submitted
- **THEN** the key SHALL be silently ignored
- **THEN** only known settings keys SHALL be saved

### Requirement: Tax rate setting is consumed in checkout

The checkout flow SHALL read the `tax_rate` setting and apply it to the order subtotal, storing the result in `orders.tax`.

#### Scenario: Tax is applied during checkout

- **WHEN** a customer completes checkout
- **THEN** the system SHALL read `tax_rate` from settings
- **THEN** `orders.tax` SHALL be set to `subtotal * tax_rate / 100`
- **THEN** the order total SHALL include the calculated tax
