# EcoSound AI Monitor - Role System Update

This document describes the changes made to simplify the role system to only two roles: **ADMIN** and **FOREST RANGER**.

## Changes Made

### 1. Database Schema Update
- Modified the `users` table to only accept two roles: `admin` and `forest_ranger`
- Updated all existing users with invalid roles to `forest_ranger`
- Set default role to `forest_ranger` for new users

### 2. Registration System Update
- Simplified the role selection dropdown to only show "Administrator" and "Forest Ranger"
- Updated validation to only accept these two roles
- Improved error messages for invalid role selections

### 3. Authentication System
- Created a new authentication helper (`includes/auth.php`) with functions:
  - `is_logged_in()` - Check if user is logged in
  - `require_login()` - Redirect to login if not authenticated
  - `get_user_role()` - Get current user's role
  - `is_admin()` - Check if current user is an administrator
  - `is_forest_ranger()` - Check if current user is a forest ranger
  - `require_admin()` - Require administrator privileges
  - `can_access_page()` - Check if user can access a specific page
  - `enforce_page_access()` - Enforce page access restrictions

### 4. Access Control Implementation
- Admin users have full access to all system features
- Forest Ranger users have read-only access to:
  - Live Monitoring
  - Sound Logs
  - Analytics
  - Their own profile
- All other features are restricted to Admin users only

### 5. UI Updates
- Simplified navigation menus based on user roles
- Updated admin panel to only show the two roles
- Cleaned up statistics display in admin panel

## Files Modified

### Core Files
- `register.php` - Updated role dropdown and validation
- `login.php` - No changes needed (already working with new schema)
- `dashboard.php` - Updated navigation and tab access based on roles
- `includes/auth.php` - New authentication helper file
- `views/admin_panel.php` - Updated role dropdown and statistics

### Database Scripts
- `update_roles.php` - Script to update existing users to new role system
- `update_database_schema.php` - Script to update database schema
- `setup_roles.php` - Combined script to run both updates
- `cleanup_roles.php` - Script to identify old role references
- `database.sql` - Already updated with new schema

## How to Apply These Changes

1. **Run the setup script:**
   ```bash
   php setup_roles.php
   ```

2. **Verify the changes:**
   - Check that all users have been updated to valid roles
   - Confirm the database schema only accepts 'admin' and 'forest_ranger'

3. **Test the system:**
   - Test registration with both roles
   - Test login with both roles
   - Verify access restrictions are working correctly

## Security Considerations

- All role checks now use the centralized authentication system
- Session management is handled consistently across all pages
- Unauthorized access attempts are redirected appropriately
- Password hashing and verification remain unchanged

## Future Maintenance

- Use `includes/auth.php` for all role-based access control
- Use `require_admin()` to protect admin-only pages
- Use `is_admin()` and `is_forest_ranger()` for role-specific logic
- Regularly audit pages to ensure proper access controls

## Rollback Procedure

If you need to rollback these changes:

1. Restore the database from a backup
2. Restore the original files from version control
3. Remove the new `includes/auth.php` file

## Contact

For any issues or questions about these changes, please contact the development team.