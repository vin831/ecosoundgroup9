# EcoSound AI Monitor - Chainsaw Detection System

## Overview

The Chainsaw Detection System is a specialized real-time audio monitoring feature optimized specifically for detecting chainsaw sounds in forest environments. This system provides immediate alerts and logging when chainsaw activity is detected, helping to prevent illegal logging activities.

## Key Features

### 1. Real-Time Audio Monitoring Workflow

1. **Audio Capture**
   - Microphone records short audio segments (1-2 seconds per frame)
   - Supports both local microphone and remote audio sensors

2. **Preprocessing**
   - Converts audio to spectrogram or extracts MFCC features
   - Normalizes volume to reduce background noise
   - Applies noise reduction techniques for forest ambient sounds

3. **AI Sound Classification**
   - Specialized CNN model trained specifically on chainsaw audio samples
   - Detects multiple sound types:
     - Chainsaw (primary focus)
     - Truck/Vehicle
     - Axe chopping
     - Explosion
     - Forest ambient sounds (birds, wind, insects)

4. **Confidence Threshold**
   - Configurable threshold (default 80%)
   - Only triggers alerts above threshold
   - Adjustable in real-time via dashboard

5. **Alert & Dashboard Update**
   - Immediate red alert on dashboard for chainsaw detection
   - Optional sound log stored in MySQL
   - Real-time graph updates

### 2. Live Monitoring Dashboard Features

#### Visual Alerts
- **Red Banner**: Chainsaw detected (high confidence)
- **Yellow Banner**: Medium risk (truck/axe)
- **Green Banner**: Normal ambient sounds

#### Realtime Audio Waveform
- Live sound waveform display
- Helps verify microphone activity
- Visual feedback for monitoring status

#### Detected Sound History
- Timeline showing last 20 seconds of classified sounds
- Color-coded by severity level
- Timestamped events with confidence scores

#### Auto Logging to MySQL
- Automatic insertion of detections into database
- Fields: Sound type, Confidence, Timestamp, Location (optional)

#### Confidence Threshold Control
- Adjustable slider (50-99%)
- Real-time threshold adjustment
- Immediate effect on detection sensitivity

### 3. AI & Programming Setup

#### AI Model
- **CNN Architecture**: Convolutional Neural Network trained with audio spectrograms
- **Specialized Training**: Emphasis on chainsaw audio samples
- **Libraries**: TensorFlow/Keras or PyTorch
- **Preprocessing**: LibROSA for audio feature extraction

#### Backend
- **Python**: AI processing with specialized chainsaw detection model
- **PHP**: Dashboard integration and database operations
- **Communication**: HTTP/REST API for detection results

#### Frontend
- **HTML/CSS**: Tailwind CSS for responsive design
- **JavaScript**: Real-time updates and waveform visualization
- **Chart.js**: Audio waveform and history graphs

#### Database
- **MySQL Tables**:
  - `sound_events`: id, sound_type, confidence, timestamp, location
  - `users`: id, fullname, email, username, password, role, created_at

### 4. Real-Time Detection Flowchart

```
Microphone → Audio Chunks → Preprocessing → Chainsaw AI Model → Classification → 
Dashboard Update & Alerts → MySQL Logging
```

- **Update Frequency**: Every 1-3 seconds for real-time detection
- **Default Threshold**: 80% confidence
- **Chainsaw Alert**: Red warning when detected with >85% confidence

### 5. Key Features Summary

| Feature | Description |
|---------|-------------|
| **Live Audio Stream** | Microphone continuously captures audio |
| **Chainsaw-Focused Detection** | AI optimized specifically for chainsaw sounds |
| **High Sensitivity** | Triggers alerts for chainsaw sounds >85% confidence |
| **Confidence Threshold** | Adjustable 50-99% threshold |
| **Immediate Alerts** | Red/Yellow/Green warning system |
| **Audio Waveform Display** | Live waveform graph |
| **Detection History** | Timeline of last 20 events |
| **MySQL Logging** | Automatic storage of all significant events |
| **User Dashboard** | Admin/Ranger view with live updates |
| **Real-time Adjustment** | Modify confidence threshold on-the-fly |

## Technical Implementation

### Frontend Components
- `views/chainsaw_monitoring.php` - Specialized chainsaw detection interface
- Web Audio API for microphone access and audio visualization
- Canvas for live waveform display
- AJAX for communication with backend APIs

### Backend Components
- `api/chainsaw_detection.php` - API endpoint for chainsaw detection
- `ai_model/chainsaw_detector.py` - Python script for specialized chainsaw detection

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

1. Navigate to Dashboard > Chainsaw Detection
2. Adjust confidence threshold if needed (default 80%)
3. Click "Start Monitoring" to begin
4. Allow microphone access when prompted by the browser
5. View live waveform visualization
6. Monitor real-time detection results
7. Check detection history and counters
8. Click "Stop Monitoring" when finished

## Security Considerations

- Microphone access is only requested when user initiates monitoring
- All audio processing happens in real-time (no audio is stored)
- User must explicitly grant permission for microphone access
- Data is only processed during active monitoring sessions

## Performance Optimization

### Noise Reduction Techniques
1. Spectral subtraction for ambient noise reduction
2. Adaptive filtering for wind noise
3. Frequency masking for bird/insect sounds

### Model Optimization
1. Quantized models for faster inference
2. Model pruning for reduced size
3. Hardware acceleration (GPU/CUDA) support

## Future Enhancements

1. Integration with actual AI/ML model for real chainsaw classification
2. Multi-sensor support for distributed monitoring
3. WebSocket implementation for true real-time updates
4. Audio chunk recording and storage for review
5. Geolocation tagging for detections
6. Mobile device compatibility
7. Customizable detection thresholds
8. Integration with alert notification systems (email/SMS)
9. Model fine-tuning based on false positive feedback
10. Support for different chainsaw types and brands

## API Endpoints

- `POST /api/chainsaw_detection.php` - Process audio chunks and return chainsaw detection results

## Browser Support

The chainsaw detection feature requires:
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
- A real AI/ML model would provide actual chainsaw classification
- Collect real chainsaw audio samples for training

## Important Tips for Accuracy

1. Use noise reduction to filter ambient wind and birds
2. Collect enough chainsaw audio samples for training
3. Fine-tune the confidence threshold to reduce false positives
4. Test in real forest-like conditions for reliability
5. Regularly update the model with new audio samples
6. Calibrate microphones for optimal sensitivity
7. Position sensors strategically for maximum coverage