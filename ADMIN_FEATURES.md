# EcoSound AI Monitor - Admin Features

## New Admin Features Added

### 1. Sensor Management
Fully functional sensor management system that allows administrators to:
- Add new sensors with location names and GPS coordinates
- View all existing sensors in a table format
- Update sensor status (Active/Inactive)
- Delete sensors

### 2. Alert Settings
Fully functional alert configuration system that allows administrators to:
- Set confidence thresholds for different sound types:
  - Chainsaw detection threshold
  - Truck detection threshold
  - Explosion detection threshold
- Configure notification methods:
  - Enable/disable email notifications
  - Enable/disable SMS notifications
- Set contact information for alerts:
  - Notification email address
  - Phone number for SMS alerts

## How to Access These Features

1. Log in as an administrator
2. Navigate to the Dashboard
3. Click on "Admin Panel" in the sidebar
4. In the System Configuration section, you will see two new cards:
   - **Sensor Management**: Click "Manage Sensors" to access the sensor management interface
   - **Alert Settings**: Click "Configure Alerts" to access the alert configuration interface

## Features Details

### Sensor Management Interface
- **Add New Sensor Form**: Allows administrators to register new monitoring sensors
- **Sensor List**: Displays all sensors with their:
  - Unique ID
  - Location name
  - GPS coordinates (latitude and longitude)
  - Current status (Active/Inactive)
  - Action controls (status update and delete)
- **Real-time Status Updates**: Change sensor status without page refresh
- **Confirmation for Deletions**: Prevents accidental sensor removal

### Alert Settings Interface
- **Threshold Sliders**: Visual sliders for setting confidence thresholds (50% to 100%)
- **Real-time Value Display**: Shows current threshold values as percentages
- **Notification Toggles**: Checkboxes to enable/disable email and SMS notifications
- **Contact Information Fields**: Input fields for notification email and phone number
- **Save Functionality**: Persists settings across sessions
- **Helpful Documentation**: Explanation of how alert thresholds work

## Technical Implementation

### File Structure
- `views/sensor_management.php` - Sensor management interface
- `views/alert_settings.php` - Alert configuration interface
- `api/sensors.php` - API endpoint for sensor data

### Security
- Both features are restricted to administrator users only
- Proper input validation and sanitization
- SQL injection prevention through prepared statements
- Cross-site request forgery protection through form handling

### Data Persistence
- Sensor data is stored in the database (`sensors` table)
- Alert settings are stored in the user session (in a production environment, these would be stored in the database)

## Future Enhancements
1. Store alert settings in the database instead of session
2. Add sensor location mapping with interactive maps
3. Implement sensor health monitoring
4. Add notification history and logs
5. Create alert templates for different scenarios