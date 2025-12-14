# Simplified Role Structure for EcoSound AI Monitor

## Overview

The EcoSound AI Monitor system has been simplified to use only four distinct user roles instead of the original eight. This change was made to eliminate duplicate dashboards and navigation content, making the system easier to manage and use.

## Simplified Roles

### 1. Administrator (admin)
**Permissions:**
- Full access to all system features
- User management (create, edit, delete users)
- Sensor management (add, configure, monitor sensors)
- Patrol deployment (assign incidents to officers)
- Comprehensive dashboard with all system metrics
- Account settings management

**Navigation Access:**
- Live Monitoring
- Enhanced Monitoring
- Sound Events Logs
- Analytics
- Upload Audio
- User Management
- Sensor Management
- Patrol Deployment
- Comprehensive Dashboard
- Account Settings

### 2. Environmental Monitoring Officer (environmental_officer)
**Permissions:**
- Access to real-time monitoring features
- Sensor management (view and manage sensor devices)
- Access to sensor status and maintenance data
- Monitor environmental sound patterns

**Navigation Access:**
- Live Monitoring
- Enhanced Monitoring
- Sound Events Logs
- Analytics
- Upload Audio
- Sensor Management
- Account Settings

### 3. Rescue/Response Officer (response_officer)
**Permissions:**
- Access to real-time monitoring features
- Patrol deployment (view assigned incidents and update statuses)
- Incident response management

**Navigation Access:**
- Live Monitoring
- Enhanced Monitoring
- Sound Events Logs
- Analytics
- Upload Audio
- Patrol Deployment
- Account Settings

### 4. NGO Environmental Watch (ngo_watch)
**Permissions:**
- Limited access to monitoring features
- View-only access to sound events and analytics
- Basic reporting capabilities

**Navigation Access:**
- Live Monitoring
- Enhanced Monitoring
- Sound Events Logs
- Analytics
- Account Settings

## Benefits of Simplified Structure

1. **Reduced Complexity**: Fewer roles make the system easier to understand and manage
2. **Eliminated Redundancy**: Removed duplicate dashboards and navigation content
3. **Clearer Permissions**: Each role has a distinct set of permissions without overlap
4. **Easier Maintenance**: Simplified codebase with fewer conditional checks
5. **Better User Experience**: Users can more easily understand their available features

## Migration from Old Roles

The following mapping was used to convert existing users to the new role structure:

| Old Role | New Role |
|----------|----------|
| admin | admin |
| ranger | environmental_officer |
| environmental_officer | environmental_officer |
| response_officer | response_officer |
| system_admin | admin |
| super_admin | admin |
| barangay_patrol | ngo_watch |
| ngo_watch | ngo_watch |

All existing users have been automatically migrated to the new role structure using the update_roles.php script.