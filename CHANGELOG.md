# Changelog

## [1.0.1] - 2024-05-22

### Security
- **Admin Authentication**: Fixed a critical vulnerability where the admin password was verified in plain text. Updated logic to use `password_verify` for all users, including admins.
- **Database**: Updated `poseperfect.sql` to store the admin password as a bcrypt hash instead of plain text.
- **API Key**: Removed hardcoded Google API key from `test_api.php`.

### Fixed
- **Admin Reset Script**: Fixed `reset-admin.php` to correctly use `role_id` (integer) instead of `role` (string) when updating or inserting the admin user. Also ensures the password is hashed.
