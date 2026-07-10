## ADDED Requirements

### Requirement: Edit profile
The system SHALL allow users to edit their name, email, phone, and address from the Profile tab. The form SHALL be pre-populated with current values. On save, the system SHALL validate the data and update the `users` table.

#### Scenario: Profile update succeeds
- **WHEN** a user submits the profile form with valid name, email, phone, and address
- **THEN** the system SHALL update the user record and display a success message

#### Scenario: Profile update with invalid email
- **WHEN** a user submits the profile form with a malformed email
- **THEN** the system SHALL display an error message and NOT update the record

### Requirement: Change password
The system SHALL allow users to change their password. The form SHALL require the current password, a new password, and confirmation. The current password SHALL be verified via bcrypt before updating.

#### Scenario: Password change succeeds
- **WHEN** a user submits the password form with the correct current password and matching new password/confirmation
- **THEN** the system SHALL hash the new password via bcrypt, update the record, and display a success message

#### Scenario: Password change with wrong current password
- **WHEN** a user submits the password form with an incorrect current password
- **THEN** the system SHALL display an error and NOT update the password
