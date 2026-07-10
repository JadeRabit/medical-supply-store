## Context

The admin sidebar (`views/admin/sidebar.ejs`) is a fixed-width `w-64` column inside a `flex h-screen` container. It has grown to include many nav items (Dashboard, Products, Orders, Users, AI Reports, AI Assistant, Demand Forecast, AI Inventory, Inventory, Segments, Categories, Coupons, Reviews, Banners, Settings, Page Analytics, Wishlist Insights, Subscribers, View Store, Logout) separated by `<hr>` dividers. The sidebar container has no overflow handling, so when the nav items exceed the viewport height they spill outside the visible sidebar and overlap the main content area.

## Goals / Non-Goals

**Goals:**
- Prevent nav items from overflowing outside the sidebar bounds
- Keep all existing nav items accessible via internal scrolling
- Maintain the dark theme styling of the sidebar

**Non-Goals:**
- No redesign of the sidebar layout or nav item order
- No changes to mobile responsive behavior (`hidden md:block`)
- No changes to the nav item content or links

## Decisions

| Decision | Choice | Rationale |
|---|---|---|
| Overflow strategy | `overflow-y-auto` on the sidebar `div` (not `nav`) | The entire sidebar column should scroll, keeping the logo/header pinned only if desired. Applying to the div is simplest and most robust. |
| Scrollbar styling | Tailwind `scrollbar-thin`, `scrollbar-thumb-gray-600`, `scrollbar-track-gray-900` via custom CSS | Matches the dark sidebar theme without requiring a separate plugin. Default browser scrollbars look jarring on dark backgrounds. |
| Pin header | Keep header in the scroll flow (no sticky) | The header is compact and scrolling with the nav items is acceptable. Sticky positioning adds complexity and can cause z-index issues. |

## Risks / Trade-offs

| Risk | Mitigation |
|---|---|
| Users may not notice the sidebar is scrollable | The scrollbar will be visible on hover/scroll. The `overflow-y-auto` is always active, so scrollbars appear naturally when content overflows. |
| Very tall screens still show a scrollbar if content exceeds viewport | This is correct behavior — the alternative (content clipping) is worse. The scrollbar is thin and themed to be unobtrusive. |
| Custom scrollbar CSS may not render in all browsers (e.g., Firefox uses different pseudo-elements) | `scrollbar-width: thin` works in Firefox. For WebKit browsers, `::-webkit-scrollbar` rules handle styling. Both are included. |
