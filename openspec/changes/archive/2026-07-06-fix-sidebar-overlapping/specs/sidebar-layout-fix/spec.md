## ADDED Requirements

### Requirement: Sidebar prevents overflow overlap

The admin sidebar SHALL contain its navigation items within its visible bounds. When the total height of nav items exceeds the viewport height, the sidebar SHALL display a scrollbar and allow internal scrolling.

#### Scenario: Sidebar overflows with many nav items

- **WHEN** the admin sidebar contains enough nav items to exceed the viewport height
- **THEN** the sidebar SHALL constrain its content with `overflow-y-auto`
- **THEN** a scrollbar SHALL appear within the sidebar
- **THEN** no nav item SHALL visually spill outside the sidebar boundaries

### Requirement: Sidebar scrollbar is styled for dark theme

The sidebar's scrollbar SHALL be styled with a thin, dark-themed appearance that matches the `bg-gray-900` background.

#### Scenario: Dark-themed scrollbar renders correctly

- **WHEN** the sidebar has overflow content
- **THEN** the scrollbar track SHALL match the sidebar background (`bg-gray-900`)
- **THEN** the scrollbar thumb SHALL be a lighter dark tone (`gray-600`)
- **THEN** the scrollbar SHALL be thin (`scrollbar-width: thin` or `width: 6px`)
