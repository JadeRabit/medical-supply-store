## ADDED Requirements

### Requirement: Account overview dashboard
The system SHALL display an account dashboard when the user visits `/account`. The dashboard SHALL show:
- A welcome message with the user's name
- Four stat cards: total orders, wishlist count, review count, saved addresses count
- A tab navigation bar with tabs: Profile, Orders, Wishlist, Addresses
- A right-aligned recent activity feed showing the last 5 actions (orders placed, reviews written, wishlist additions)

#### Scenario: Dashboard loads with user data
- **WHEN** a logged-in user navigates to `/account`
- **THEN** the system SHALL display the dashboard with the user's name, stat cards populated from the database, and the Profile tab active by default

#### Scenario: Recent activity feed shows mixed actions
- **WHEN** a user has placed orders, written reviews, and added wishlist items
- **THEN** the activity feed SHALL show the 5 most recent events across all three types, ordered by date descending, each with an icon and description

#### Scenario: Unauthenticated user redirected
- **WHEN** a user who is not logged in visits `/account`
- **THEN** the system SHALL redirect to `/auth/login`
