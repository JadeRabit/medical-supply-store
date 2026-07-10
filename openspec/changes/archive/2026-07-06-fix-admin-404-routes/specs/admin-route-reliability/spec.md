## ADDED Requirements

### Requirement: Dev server auto-restarts on route/view changes

The project SHALL provide a `npm run dev` command that starts the server with nodemon, watching for changes in `routes/`, `views/`, and `*.js` files.

#### Scenario: Developer runs npm run dev

- **WHEN** developer runs `npm run dev`
- **THEN** the server SHALL start via nodemon
- **THEN** changing a route file SHALL automatically restart the server
- **THEN** the new route SHALL be accessible without manual restart

### Requirement: Async route errors surface as 500 responses

Admin route handlers SHALL catch async errors and forward them to Express error handling middleware.

#### Scenario: Database query fails in admin route

- **WHEN** an async route handler throws an error
- **THEN** the error SHALL be caught and passed to `next(err)`
- **THEN** Express SHALL respond with a 500 status code and the error message

### Requirement: EJS views render safely with missing variables

Admin EJS views SHALL use default/fallback values for all template variables to prevent "is not defined" ReferenceErrors.

#### Scenario: View variable is undefined

- **WHEN** a view is rendered without a variable that the template references
- **THEN** the template SHALL use a fallback value (empty array, empty string, or 0)
- **THEN** no ReferenceError SHALL be thrown
