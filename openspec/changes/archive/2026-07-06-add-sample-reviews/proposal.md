## Why

The landing page has a "What Our Customers Say" section that displays random reviews, but the database has no sample review data. Adding example reviews with realistic medical supply feedback ensures the section is populated immediately after seeding.

## What Changes

- Add 3 additional sample user accounts (besides admin and John) to seed.js for reviewer diversity
- Add 10+ sample reviews with varied ratings (3-5 stars), realistic medical product comments, and timestamps
- Reviews reference existing products by slug lookups

## Capabilities

### New Capabilities
- *(No new capabilities - seed data only)*

### Modified Capabilities
- *(No spec-level requirement changes)*

## Impact

- **seed.js** – Add sample users and review insert statements with product slug lookups
- **No schema, route, or view changes**
