# EcoSound AI Monitor - Real-Time Audio Monitoring

## Overview

The Real-Time Audio Monitoring feature enables continuous acoustic surveillance by constantly analyzing audio input from the user's microphone. The system detects environmental sounds as they happen and provides instant feedback through visual indicators and alerts.

## Features Implemented

### 1. Live Audio Waveform Display
- Real-time visualization of microphone input
- Dynamic waveform that updates as sound is captured

### 2. Continuous AI Detection
- Audio analysis every 2-5 seconds
- Automatic processing without user intervention

### 3. Real-Time Alerts
- Instant display of detected sounds
- Color-coded severity indicators (High Risk, Suspicious, Normal)

### 4. Auto Logging to Database
- All detections are stored in the system
- Historical data available for review

### 5. Sound Severity Levels
- 🔴 High danger — Chainsaw, Explosion, Gunshot
- 🟡 Medium danger — Truck, Axe Chopping
- 🟢 Safe — Forest ambient sounds (Birds, Wind, Insects)

### 6. Real-Time Sound History Timeline
- Shows the last 10 detected sounds
- Timestamped events with confidence levels

### 7. Live Updating Dashboard
- Dynamic UI updates without page reload
- Continuous counter updates for each severity level

## Technical Implementation

### Frontend Components
- `views/realtime_monitoring.php` - Main interface for real-time monitoring
- Web Audio API for microphone access and audio visualization
- Canvas for live waveform display
- AJAX for communication with backend APIs

### Backend Components
- `api/process_audio.php` - API endpoint for audio processing
- Simulated AI detection (in a real implementation, this would connect to the Python ML model)

### Data Flow
1. User clicks "Start Monitoring"
2. Browser requests microphone access
3. Audio stream is captured and visualized
4. Audio chunks are sent to backend API
5. AI model processes audio and returns detection results
6. Frontend updates dashboard with results
7. Events are logged to database
8. Counters and history are updated in real-time

## How to Use

1. Navigate to Dashboard > Real-Time Monitoring
2. Click "Start Monitoring" to begin
3. Allow microphone access when prompted by the browser
4. View live waveform visualization
5. Monitor real-time detection results
6. Check detection history and counters
7. Click "Stop Monitoring" when finished

## Security Considerations

- Microphone access is only requested when user initiates monitoring
- All audio processing happens in real-time (no audio is stored)
- User must explicitly grant permission for microphone access
- Data is only processed during active monitoring sessions

## Future Enhancements

1. Integration with actual AI/ML model for real sound classification
2. Multi-sensor support for distributed monitoring
3. WebSocket implementation for true real-time updates
4. Audio chunk recording and storage for review
5. Geolocation tagging for detections
6. Mobile device compatibility
7. Customizable detection thresholds
8. Integration with alert notification systems

## API Endpoints

- `POST /api/process_audio.php` - Process audio chunks and return detection results

## Browser Support

The real-time monitoring feature requires:
- Modern browser with Web Audio API support
- Microphone access permissions
- JavaScript enabled

## Troubleshooting

### Microphone Access Issues
- Ensure browser has permission to access microphone
- Check that no other applications are using the microphone
- Verify that the device has a working microphone

### Visualization Problems
- Ensure browser supports Canvas API
- Check that JavaScript is enabled
- Verify sufficient system resources

### Detection Accuracy
- In the current implementation, detections are simulated
- A real AI/ML model would provide actual sound classification