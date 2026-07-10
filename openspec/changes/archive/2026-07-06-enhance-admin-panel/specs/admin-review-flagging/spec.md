## ADDED Requirements

### Requirement: Admin can flag and unflag reviews

The admin reviews page SHALL include a flag/unflag toggle for each review.

#### Scenario: Flag a review
- **WHEN** an admin clicks the flag button on a review
- **THEN** a row SHALL be inserted into `review_flags` and the button SHALL show flagged state

#### Scenario: Unflag a review
- **WHEN** an admin clicks the unflag button on a flagged review
- **THEN** the corresponding `review_flags` row SHALL be deleted and the button SHALL show unflagged state
