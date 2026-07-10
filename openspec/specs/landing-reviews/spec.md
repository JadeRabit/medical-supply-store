## Purpose

Display customer reviews and wishlist interactions on the landing page to provide social proof and improve user engagement.

## Requirements

### Requirement: Landing page displays random customer reviews

The landing page SHALL display a "What Our Customers Say" section showing random reviews from across the store.

#### Scenario: Reviews exist and are displayed

- **WHEN** a user visits the landing page
- **THEN** the page SHALL show up to 4 random reviews, each including the reviewer's name, star rating, review comment, and the product name they reviewed

#### Scenario: No reviews exist

- **WHEN** a user visits the landing page and there are zero reviews in the database
- **THEN** the reviews section SHALL be hidden entirely

#### Scenario: Review data refreshes on each page load

- **WHEN** a user refreshes the landing page
- **THEN** the displayed reviews MAY differ from the previous load (random selection)

### Requirement: Wishlist button on landing page product cards

Each product card in the "Best Selling Products" and "New Arrivals" sections SHALL include a wishlist toggle button (heart icon).

#### Scenario: Logged-in user clicks wishlist heart

- **WHEN** a logged-in user clicks the heart icon on a product card
- **THEN** the heart SHALL toggle between filled (red, wishlisted) and outline (gray, not wishlisted) state
- **AND** the wishlist state SHALL persist via `POST /api/wishlist/add` and `POST /api/wishlist/remove`

#### Scenario: Logged-out user clicks wishlist heart

- **WHEN** a guest user clicks the heart icon on a product card
- **THEN** the user SHALL be redirected to the login page
