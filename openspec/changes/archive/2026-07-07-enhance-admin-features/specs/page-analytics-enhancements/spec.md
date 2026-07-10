## ADDED Requirements

### Requirement: All front-end pages are tracked

The system SHALL insert a page visit record for every front-end route (not admin routes).

#### Scenario: User visits product listing page

- **WHEN** a user visits `/products`
- **THEN** a record SHALL be inserted into `page_visits` with the page path, IP, user-agent, and referrer

#### Scenario: User visits product detail page

- **WHEN** a user visits `/products/:slug`
- **THEN** a record SHALL be inserted into `page_visits` with the page path

#### Scenario: User visits cart/checkout/account pages

- **WHEN** a user visits `/cart`, `/checkout`, or `/account`
- **THEN** a record SHALL be inserted into `page_visits` with the respective page path

### Requirement: Page visit tracking captures IP, user-agent, and referrer

The page visit tracking SHALL populate the `ip`, `user_agent`, and `referrer` fields in the `page_visits` table.

#### Scenario: Tracking captures request metadata

- **WHEN** a page visit is recorded
- **THEN** `req.ip` SHALL be stored in the `ip` column
- **THEN** `req.headers['user-agent']` SHALL be stored in the `user_agent` column
- **THEN** `req.headers['referer']` SHALL be stored in the `referrer` column

### Requirement: Page analytics shows more stat cards

The page analytics page SHALL display at least: Total Visits, Unique Visitors (by IP), Avg Visits/Day, and Most Visited Page.

#### Scenario: Admin views analytics page

- **WHEN** admin navigates to the page analytics page
- **THEN** the page SHALL display stat cards for Total Visits, Unique Visitors (distinct IPs), Average Visits Per Day (last 30 days), and Most Visited Page
