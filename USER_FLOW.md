# EcoSound AI Monitor - User Flow

## Overview
This document describes the user journey through the EcoSound AI Monitor system, covering both ranger and administrator workflows.

## User Roles
1. **Ranger**: Field personnel who monitor forests and respond to alerts
2. **Administrator**: System managers who configure settings and oversee operations

## Ranger User Flow

```mermaid
graph TD
    A[Ranger Login] --> B[Dashboard Access]
    B --> C{Select Monitoring Mode}
    C -->|Live Monitoring| D[Browser-Based Audio Detection]
    C -->|Enhanced Monitoring| E[Advanced Real-Time Detection]
    C -->|Audio Detection| F[Chainsaw-Specific Monitoring]
    
    D --> G[Start Microphone Access]
    G --> H[Real-Time Sound Analysis]
    H --> I{Sound Detected?}
    I -->|Yes - High Confidence| J[Alert Generated]
    I -->|Yes - Low Confidence| K[Logged for Review]
    I -->|No| H
    
    E --> L[Configure Detection Parameters]
    L --> M[Start Enhanced Monitoring]
    M --> N[Advanced Analysis with CNN]
    N --> O{Enhanced Detection}
    O -->|Verified Threat| P[High-Priority Alert]
    O -->|Possible Threat| Q[Medium-Priority Alert]
    O -->|Normal| R[Background Logging]
    
    F --> S[Set Confidence Threshold]
    S --> T[Activate Chainsaw Detection]
    T --> U[Dual Verification Process]
    U --> V{Chainsaw Confirmed?}
    V -->|3+ Detections + 90%+ Confidence| W[Immediate Alert]
    V -->|Unverified| X[Continue Monitoring]
    
    J --> Y[View Alert Details]
    P --> Y
    W --> Y
    
    Y --> Z{Response Action}
    Z -->|Acknowledge| AA[Mark as Reviewed]
    Z -->|Investigate| AB[Field Response Initiated]
    Z -->|Escalate| AC[Notify Supervisor]
    
    K --> AD[Review Historical Events]
    Q --> AD
    R --> AD
    AD --> AE[Filter by Date/Sound Type/Confidence]
```

## Administrator User Flow

```mermaid
graph TD
    A[Admin Login] --> B[Admin Dashboard]
    B --> C{Select Management Area}
    C -->|User Management| D[Manage Ranger Accounts]
    C -->|Sensor Management| E[Configure Detection Sensors]
    C -->|Alert Settings| F[Customize Alert Parameters]
    C -->|System Analytics| G[View Detection Statistics]
    
    D --> H[Add New Ranger]
    D --> I[Modify Existing Accounts]
    D --> J[Deactivate Accounts]
    H --> K[Set Permissions]
    I --> K
    J --> K
    
    E --> L[Add New Sensor Locations]
    E --> M[Update Sensor Coordinates]
    E --> N[Monitor Sensor Status]
    L --> O[GPS Coordinate Entry]
    M --> O
    N --> P[Health Check Reports]
    
    F --> Q[Adjust Confidence Thresholds]
    F --> R[Configure Alert Recipients]
    F --> S[Set Notification Methods]
    Q --> T[System-Wide Settings]
    R --> T
    S --> T
    
    G --> U[View Detection Trends]
    G --> V[Generate Reports]
    G --> W[Export Data]
    U --> X[Charts and Graphs]
    V --> X
    W --> X
    X --> Y[Download PDF/CSV]
```

## Detailed Interaction Steps

### Ranger Workflow Details

1. **Authentication**
   - Navigate to login page
   - Enter credentials
   - System validates and grants access

2. **Dashboard Navigation**
   - View system status indicators
   - Select monitoring mode based on needs
   - Access previous detection history

3. **Live Monitoring Mode**
   - Grant browser microphone access
   - Set confidence threshold (80-99%)
   - View real-time waveform and spectrogram
   - Receive immediate alerts for high-confidence detections
   - Log all detections for future review

4. **Enhanced Monitoring Mode**
   - Configure advanced detection parameters
   - Enable dual verification for critical sounds
   - View detailed probability breakdowns
   - Access enhanced visualization tools
   - Receive prioritized alerts based on threat level

5. **Chainsaw-Specific Monitoring**
   - Set strict 90% confidence threshold
   - Activate dual verification protocol
   - Require 3 detections within 3 seconds
   - Minimize false positive alerts
   - Generate immediate field response notifications

6. **Alert Response**
   - View alert details (time, location, confidence)
   - Acknowledge receipt of alert
   - Initiate field investigation if required
   - Escalate to supervisor for critical threats
   - Update alert status in system

### Administrator Workflow Details

1. **Authentication**
   - Navigate to admin login portal
   - Enter administrative credentials
   - System validates elevated permissions

2. **User Management**
   - Create new ranger accounts
   - Modify existing user permissions
   - Deactivate compromised accounts
   - Reset forgotten passwords
   - Monitor user activity logs

3. **Sensor Management**
   - Register new sensor locations
   - Update GPS coordinates
   - Monitor sensor health status
   - Schedule maintenance activities
   - Decommission obsolete sensors

4. **Alert Configuration**
   - Adjust system-wide confidence thresholds
   - Configure notification recipients
   - Set escalation procedures
   - Customize alert messaging
   - Define response protocols

5. **Analytics and Reporting**
   - View detection trends over time
   - Generate compliance reports
   - Export data for external analysis
   - Identify high-activity zones
   - Assess system performance metrics

## Integration Points

1. **AI/ML Engine**
   - Real-time audio processing
   - Sound classification with confidence scoring
   - Dual verification protocol enforcement
   - Continuous model improvement feedback

2. **Database Layer**
   - Secure storage of detection events
   - User account management
   - Sensor location tracking
   - Alert history and status updates

3. **Notification System**
   - Email alerts for critical detections
   - SMS notifications for immediate threats
   - Dashboard notifications for all users
   - Integration with external alerting services

4. **External APIs**
   - GPS mapping services for location data
   - Weather services for environmental context
   - Emergency response coordination systems
   - Government regulatory reporting interfaces

## Error Handling and Recovery

1. **Network Issues**
   - Local buffering of detection events
   - Automatic sync when connectivity restored
   - Offline mode for critical functions
   - Alert for extended offline periods

2. **Hardware Failures**
   - Sensor status monitoring
   - Automatic failover to backup systems
   - Maintenance scheduling notifications
   - Diagnostic reporting tools

3. **Software Errors**
   - Graceful degradation of non-critical features
   - Detailed error logging for troubleshooting
   - Automatic restart of failed processes
   - User-friendly error messages

4. **Security Incidents**
   - Intrusion detection and prevention
   - Automated account lockout for suspicious activity
   - Audit trails for all system access
   - Regular security patch deployment