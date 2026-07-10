## Why

The admin sidebar contains many navigation items that can overflow its container, causing items to spill outside the sidebar's visible boundaries and overlap the main content area. This makes navigation difficult and the admin panel look broken.

## What Changes

- Add `overflow-y-auto` to the sidebar container so overflowing nav items become scrollable
- Add a custom scrollbar style for the dark sidebar background so it looks polished
- Ensure the sidebar respects the viewport height and doesn't clip or overlap content

## Capabilities

### New Capabilities
- `sidebar-layout-fix`: Fixed admin sidebar overflow behavior so nav items scroll internally instead of overflowing into the content area

### Modified Capabilities

<!-- No existing specs are being modified -->

## Impact

- `views/admin/sidebar.ejs`: Add `overflow-y-auto` class and scrollbar styling to the sidebar div
