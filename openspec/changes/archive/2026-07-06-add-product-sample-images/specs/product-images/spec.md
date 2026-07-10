## ADDED Requirements

### Requirement: Product images displayed throughout the store

Products SHALL display an image when one is available, falling back to a generic icon when none is set.

#### Scenario: Product has an image

- **WHEN** a product has a non-empty `image` field
- **THEN** the image SHALL be rendered as an `<img>` tag on product cards, product detail, cart items, wishlist items, and order items

#### Scenario: Product has no image

- **WHEN** a product has an empty or null `image` field
- **THEN** a fallback Font Awesome box icon SHALL be displayed instead
