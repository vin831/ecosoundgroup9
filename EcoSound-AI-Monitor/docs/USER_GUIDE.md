# User Guide

## 📖 Introduction

Welcome to EcoSound AI Monitor, a cutting-edge system designed to detect illegal logging activities in real-time using artificial intelligence and audio classification. This guide will walk you through all the features and functionalities of the system.

## 🚀 Quick Start

### 1. Account Setup
1. Visit the login page at `http://localhost:3000/login`
2. If you don't have an account, click "Register now"
3. Fill in your details and select your role (Ranger, Monitor, or Admin)
4. Check your email for account verification (if enabled)
5. Log in with your credentials

### 2. Begin Monitoring
1. Navigate to the "Monitoring" page
2. Click "Start Monitoring" to begin real-time detection
3. Grant microphone permissions when prompted by your browser
4. The system will now listen for illegal logging sounds

### 3. Respond to Alerts
1. When a threat is detected, you'll see:
   - Visual alert on the monitoring page
   - SMS/call notification (if configured)
   - Entry in the alert logs
2. Verify the threat in the "Alert Logs" section
3. Take appropriate action based on your role

## 🖥️ Dashboard Overview

The dashboard provides an overview of the system's current status:

### System Controls
- **Start/Stop Monitoring**: Begin or pause real-time detection
- **Confidence Threshold**: Adjust sensitivity (90-99%)
- **System Status**: Current operational state

### Current Detection
- **Sound Label**: What's currently being detected
- **Confidence Level**: AI certainty percentage
- **Threat Indicator**: Color-coded threat level
- **Statistics**: Counts of high/medium/normal detections

### Audio Visualization
- Real-time waveform display
- Spectrogram visualization
- Intensity meter

## 🔍 Monitoring Page

The monitoring page is the heart of the EcoSound system:

### Main Display
- Large-format current detection information
- Prominent threat indicators
- Confidence visualization

### Detection History
- Timeline of recent detections
- Confidence levels for each detection
- Timestamps for all events

### Manual Alert
- Send immediate alert regardless of AI detection
- Useful for visual confirmation of threats

### Settings
- Confidence threshold adjustment
- Detection rules display
- System information

## 🚨 Alert Management

### Viewing Alerts
Navigate to the "Alert Logs" page to see all system alerts:

1. **Verified Threats**: Confirmed illegal logging activities
2. **Pending Review**: Detections requiring human verification
3. **False Positives**: Incorrect detections to ignore

### Alert Actions
- **Verify**: Confirm a detection as a real threat
- **False +**: Mark a detection as incorrect
- **View**: See detailed information about an alert

### Alert Details
Each alert includes:
- Timestamp of detection
- Type of sound detected
- Confidence level
- Location information
- Spectrogram visualization
- Status (Verified/Pending/False Positive)

## 📱 Device Management

### Registering Devices
1. Go to the "Devices" page
2. Fill in device information:
   - Device name
   - Device type (Sensor Station, Mobile Unit, etc.)
   - Location assignment
3. Click "Register Device"

### Managing Devices
- View all registered devices
- Check device status (Active/Inactive)
- See last communication time
- Edit device information

## 👤 User Management (Admin Only)

Administrators have additional capabilities:

### User Roles
- **Admin**: Full system access
- **Ranger**: Monitoring and alert response
- **Monitor**: View-only dashboard access

### User Administration
- Create/delete user accounts
- Assign/modify user roles
- Reset passwords
- View user activity logs

## ⚙️ System Configuration

### Confidence Settings
Adjust the minimum confidence level required for threat detection:
- **90%**: Most sensitive, may produce false positives
- **95%**: Balanced setting (recommended)
- **99%**: Highest certainty, may miss some threats

### Notification Settings
Configure how you receive alerts:
- SMS notifications
- Phone call alerts
- Email notifications
- In-app popups

### Location Settings
Manage location tracking:
- GPS accuracy settings
- IP geolocation fallback
- Location privacy controls

## 🔧 Troubleshooting

### Common Issues

#### Microphone Access Denied
1. Check browser permissions for microphone access
2. Ensure no other applications are using the microphone
3. Verify system microphone settings
4. Try refreshing the page

#### No Detections Occurring
1. Ensure monitoring is active
2. Check that audio is being received (watch waveform)
3. Verify confidence threshold is appropriate
4. Confirm microphone placement

#### False Positives
1. Review detection history
2. Mark false detections as "False Positive"
3. Consider adjusting confidence threshold
4. Report persistent issues to system administrator

#### Connection Problems
1. Verify internet connectivity
2. Check that backend services are running
3. Ensure firewall isn't blocking connections
4. Restart the application

### System Status Indicators

- 🟢 **Green**: System fully operational
- 🟡 **Yellow**: Partial functionality or warnings
- 🔴 **Red**: Critical issues requiring attention
- ⚪ **Gray**: System inactive or initializing

## 📊 Analytics and Reporting

### Detection Statistics
- Total detections over time
- Threat distribution by type
- Confidence level trends
- Geographic heat maps

### Performance Metrics
- System uptime
- Detection accuracy
- Response times
- Resource utilization

### Exporting Data
- Export alert logs as CSV
- Download detection reports
- Generate compliance documentation

## 🔒 Security Best Practices

### Account Security
- Use strong, unique passwords
- Enable two-factor authentication (if available)
- Regularly update your password
- Log out when finished

### Data Privacy
- Protect sensitive location information
- Follow organizational data handling policies
- Report any suspected security breaches

### Network Security
- Use secure networks when possible
- Avoid public Wi-Fi for system administration
- Keep software updated
- Monitor for unauthorized access

## 📞 Support and Maintenance

### Getting Help
- Consult this user guide
- Contact your system administrator
- Check system documentation
- Submit support tickets (if available)

### Regular Maintenance
- Update software regularly
- Monitor system health
- Backup critical data
- Review security settings

### System Updates
- Watch for update notifications
- Schedule maintenance windows
- Test updates in staging environment
- Roll back if issues occur

## 🌐 Mobile Usage

The EcoSound AI Monitor is fully responsive and works on mobile devices:

### Mobile Features
- Touch-optimized interface
- GPS location tracking
- Mobile notifications
- Battery usage optimization

### Mobile Considerations
- Ensure adequate battery life
- Use headphones with microphone for better audio
- Enable location services for accurate positioning
- Consider data usage when streaming audio

## 🎯 Advanced Features

### Custom Detection Rules
- Define specific sound patterns to monitor
- Set custom confidence thresholds per sound type
- Create exclusion zones for known false positives

### Integration Capabilities
- API access for custom integrations
- Webhook support for third-party notifications
- Database export for analytics platforms
- IoT device connectivity

### Scheduled Monitoring
- Set automatic monitoring schedules
- Configure quiet hours
- Define location-based activation
- Create recurring monitoring tasks

## 📈 Performance Optimization

### For Best Results
- Place microphone in optimal acoustic position
- Minimize background noise sources
- Ensure stable internet connection
- Use modern browsers for best compatibility

### Resource Management
- Monitor system resource usage
- Close unused browser tabs
- Restart application periodically
- Upgrade hardware if experiencing performance issues

This user guide provides comprehensive information for using the EcoSound AI Monitor system effectively. For additional assistance, consult your system administrator or technical documentation.