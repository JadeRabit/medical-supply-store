## Context

The admin panel (`routes/admin.js`) has route handlers for `/categories`, `/settings`, `/page-analytics`, and `/wishlist-insights`. All view files exist. Testing on a restarted server confirms all four pages return HTTP 200 with valid content. The root cause of 404s is that Express loads routes at startup — any routes added after the server starts are invisible until restart. There is also a pre-existing EJS reference error in `lots.ejs` (`successMsg is not defined`).

## Goals / Non-Goals

**Goals:**
- Make new admin routes immediately available without manual restart in development
- Fix pre-existing EJS reference error in lots.ejs
- Ensure all four new admin views render without errors even with empty data

**Non-Goals:**
- No redesign of route structure or middleware
- No changes to production deployment configuration

## Decisions

| Decision | Choice | Rationale |
|---|---|---|
| Dev auto-restart | Add nodemon as devDependency with `npm run dev` script | Standard Express practice. Detects file changes in routes/ and views/ and restarts automatically. |
| Error handling | Wrap async route handlers in try/catch with next(err) to surface 500 errors properly | Without error handling, thrown exceptions cause silent failures or unhandled rejections. |
| View variable safety | Ensure all EJS views use default/fallback values for variables passed from routes | Prevents "is not defined" ReferenceErrors when data is missing or empty. |

## Risks / Trade-offs

| Risk | Mitigation |
|---|---|
| nodemon adds a dev dependency with potential vulnerabilities | It is a dev-only dependency, not included in production installs |
| Wrapping every handler in try/catch adds boilerplate | Use a shared asyncHandler wrapper function instead of per-handler try/catch |
