## ADDED Requirements

### Requirement: Admin can manage categories

The admin panel SHALL provide full CRUD (create, read, update, delete) for product categories.

#### Scenario: List categories
- **WHEN** an admin navigates to the categories page
- **THEN** all categories SHALL be displayed in a table with name, slug, description, and product count

#### Scenario: Create category
- **WHEN** an admin submits the add-category form with name, slug, and description
- **THEN** the category SHALL be created and the admin redirected to the categories list

#### Scenario: Edit category
- **WHEN** an admin submits the edit-category form
- **THEN** the category SHALL be updated

#### Scenario: Delete category
- **WHEN** an admin clicks delete on a category that has no products
- **THEN** the category SHALL be removed
