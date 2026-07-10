## ADDED Requirements

### Requirement: Admin can edit banners and upload images

The admin panel SHALL support editing existing banners and uploading an image when creating or editing a banner.

#### Scenario: Edit banner
- **WHEN** an admin navigates to the edit-banner page for an existing banner
- **THEN** the form SHALL be pre-filled with the banner's current title, subtitle, link, bg_color, sort_order, and is_active state

#### Scenario: Upload banner image
- **WHEN** an admin creates or edits a banner and selects an image file
- **THEN** the image SHALL be uploaded via multer and stored in the banners.image field
