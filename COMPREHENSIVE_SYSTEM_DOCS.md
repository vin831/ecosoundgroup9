# EcoSound AI Monitor - Comprehensive System Documentation

## 🌿 Overview

EcoSound AI Monitor is a sophisticated real-time sound detection system designed to identify and monitor illegal environmental activities using advanced machine learning techniques. The system focuses exclusively on detecting 6 specific sound categories that indicate harmful activities in protected forest areas.

## 🎯 Target Sound Categories

1. **Chainsaw** - Illegal logging activities
2. **Gunshot** - Illegal hunting activities  
3. **Explosion** - Illegal mining/blasting activities
4. **Heavy Machinery** - Unauthorized heavy equipment operation
5. **Abnormal Bird Call** - Environmental disturbance indicators
6. **Silence** - No significant sound detected

## 🏗️ System Architecture

### High-Level Architecture

```
┌─────────────────┐    ┌──────────────────┐    ┌────────────────────┐
│   Microphone    │────│  Audio Capture   │────│  Feature Extractor │
└─────────────────┘    └──────────────────┘    └────────────────────┘
                                                              │
                                                              ▼
┌─────────────────┐    ┌──────────────────┐    ┌────────────────────┐
│  MySQL Database │────│  PHP Backend     │────│  Web Interface     │
└─────────────────┘    └──────────────────┘    └────────────────────┘
                              ▲                         ▲
                              │                         │
                    ┌──────────────────┐    ┌────────────────────┐
                    │  AI Model        │────│  WebSocket Server  │
                    └──────────────────┘    └────────────────────┘
```

### Component Breakdown

#### 1. AI Model Components (Python)
- **Model Training**: Uses TensorFlow/Keras with CNN architecture
- **Feature Extraction**: Librosa library for MFCC and Mel-spectrogram processing
- **Real-time Detection**: WebSocket-based streaming detection system
- **Stabilization**: Rolling window algorithm (5-frame minimum) to prevent flickering

#### 2. Backend Components (PHP)
- **User Authentication**: Secure login and role-based access control
- **Database Management**: MySQL storage for users and sound events
- **API Endpoints**: RESTful services for frontend communication
- **Event Logging**: Automatic recording of all detections

#### 3. Frontend Components (HTML/CSS/JS)
- **Responsive UI**: TailwindCSS-powered modern interface
- **Real-time Visualization**: Live audio waveform and spectrogram displays
- **Dashboard Analytics**: Charts and statistics for monitoring trends
- **Multi-page Interface**: Comprehensive navigation system

## 🧠 AI Model Specifications

### Technical Implementation
- **Framework**: TensorFlow 2.x with Keras
- **Preprocessing**: Librosa for audio feature extraction
- **Features**: MFCC (13 coefficients) + Mel-spectrogram (128 bands)
- **Architecture**: 1D CNN with Batch Normalization and Dropout
- **Input Shape**: (141,) features per 2-second audio chunk
- **Output Classes**: 6 target sound categories

### Model Architecture Details
```
Input Layer (141,)
├── Reshape to (141, 1)
├── Conv1D (32 filters, kernel=3) + BatchNorm + MaxPool + Dropout(0.25)
├── Conv1D (64 filters, kernel=3) + BatchNorm + MaxPool + Dropout(0.25)
├── Conv1D (128 filters, kernel=3) + BatchNorm + MaxPool + Dropout(0.25)
├── Global Average Pooling
├── Dense (256) + BatchNorm + Dropout(0.5)
├── Dense (128) + Dropout(0.5)
└── Output Dense (6) + Softmax
```

### Performance Characteristics
- **Confidence Threshold**: 0.60 minimum for positive detection
- **Stabilization**: ≥4 out of 5 frames must match for classification change
- **Processing Rate**: 1 detection per second for real-time monitoring
- **Silence Detection**: Audio below threshold classified as "Silence"

## 🌐 WebSocket Streaming Protocol

### Connection Endpoint
```
WebSocket: ws://localhost:8765
```

### Message Format

#### Client to Server
```json
{
  "type": "audio_chunk",
  "audio_data": [0.1, 0.2, 0.3, ...]  // Array of audio samples
}
```

#### Server to Client
```json
{
  "sound": "Chainsaw",
  "confidence": 0.93,
  "timestamp": "2025-01-01 12:42:00",
  "severity": "high",
  "message": "Chainsaw detected – possible illegal logging."
}
```

## 🗄️ Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'forest_ranger') DEFAULT 'forest_ranger',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Sound Events Table
```sql
CREATE TABLE sound_events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sound_type VARCHAR(50) NOT NULL,
    confidence DECIMAL(5,4) NOT NULL,
    sensor_location VARCHAR(100) DEFAULT 'Default Location',
    audio_path VARCHAR(255),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Detection Details Table
```sql
CREATE TABLE detection_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    sound_class VARCHAR(50) NOT NULL,
    probability DECIMAL(5,4) NOT NULL,
    FOREIGN KEY (event_id) REFERENCES sound_events(id) ON DELETE CASCADE
);
```

## 🔧 API Endpoints

### Authentication & User Management
- `POST /api/login.php` - User login
- `POST /api/register.php` - User registration
- `GET /api/logout.php` - User logout

### Sound Detection
- `POST /api/process_audio.php` - Process audio chunks (simulated)
- `POST /api/save_sound_event.php` - Save detection results
- `GET /api/sound_events.php` - Retrieve recent detections
- `GET /api/event_counts.php` - Get detection statistics

### System Status
- `GET /api/health.php` - System health check
- `GET /api/sensors.php` - Sensor information (placeholder)

## 🖥️ Frontend Pages

1. **Landing Page** - Welcome and system overview
2. **Login Page** - User authentication
3. **Registration Page** - New user signup
4. **Dashboard** - Main control center
5. **Live Monitoring** - Real-time audio detection
6. **Analytics** - Statistical charts and trends
7. **Sound Logs** - Historical event records
8. **User Management** - Admin-only user controls

## 👥 User Roles

### Administrator
- Full system access
- User management capabilities
- Advanced analytics and reporting
- System configuration options

### Forest Ranger
- Real-time monitoring access
- Event logging and reporting
- Basic analytics viewing
- Standard operational controls

## 🛡️ Security Features

- Password hashing with bcrypt
- Session-based authentication
- Role-based access control
- Input validation and sanitization
- CSRF protection mechanisms
- Secure database connections

## 🚀 Setup and Installation

### Prerequisites
- PHP 7.4+
- MySQL 5.7+
- Python 3.8+
- Node.js and npm
- Apache or Nginx web server
- Composer for PHP dependencies

### Python Dependencies
```bash
pip install -r ai_model/requirements.txt
```

Required packages:
- numpy>=1.21.0
- librosa>=0.9.0
- tensorflow>=2.8.0
- scikit-learn>=1.0.0
- flask>=2.0.0
- websockets>=10.0

### Database Setup
1. Create MySQL database named `ecosound`
2. Execute `database.sql` to create tables
3. Configure `config.php` with database credentials

### Starting Services
```bash
# Start WebSocket server
python ai_model/websocket_server.py

# Start HTTP API (optional)
python ai_model/http_api.py
```

## 📊 Dashboard Features

### Live Monitoring Panel
- Real-time sound classification display
- Confidence percentage visualization
- Color-coded risk indicators (Red/Yellow/Green)
- Audio waveform and spectrogram visualization
- Continuous 1-second updates

### Analytics Panel
- Daily detection summaries
- Illegal activity frequency tracking
- Monthly trend analysis
- Sound category distribution charts
- Risk level statistics

## 🎨 UI/UX Design

### Color Scheme
- **Primary**: Forest Green (#228B22)
- **Danger**: Red (#DC2626)
- **Warning**: Yellow (#FBBF24)
- **Success**: Green (#10B981)
- **Neutral**: Gray (#9CA3AF)

### Responsive Design
- Mobile-first approach
- Tablet and desktop optimizations
- Flexible grid layouts
- Touch-friendly controls

## 🧪 Testing and Validation

### AI Model Testing
- Cross-validation during training
- Confusion matrix analysis
- Precision/recall metrics
- Real-world audio sample testing

### System Integration Testing
- WebSocket connectivity verification
- Database CRUD operations
- API endpoint validation
- Frontend-backend communication

## 📈 Performance Metrics

### Detection Accuracy
- Target: ≥90% accuracy for target sound categories
- False positive rate: ≤5% for non-target sounds
- Response time: ≤1 second per detection

### System Reliability
- Uptime target: 99.5%
- Recovery time: ≤30 seconds after failure
- Scalability: Support for multiple concurrent users

## 🆘 Troubleshooting

### Common Issues

1. **WebSocket Connection Failed**
   - Verify Python servers are running
   - Check firewall settings
   - Confirm port 8765 is available

2. **Database Connection Error**
   - Verify MySQL service is running
   - Check database credentials in config.php
   - Ensure ecosound database exists

3. **Microphone Access Denied**
   - Grant browser microphone permissions
   - Check system microphone settings
   - Verify SSL/HTTPS requirements

### Debugging Steps
1. Check browser console for JavaScript errors
2. Review server logs for Python exceptions
3. Validate database connectivity with test scripts
4. Confirm all dependencies are properly installed

## 📚 Future Enhancements

### Planned Features
- GPS/location tracking integration
- Email/SMS alert notifications
- Mobile application development
- Advanced audio filtering algorithms
- Multi-language support
- Cloud deployment options

### Research Directions
- Improved noise reduction techniques
- Transfer learning for specialized environments
- Edge computing deployment
- Integration with IoT sensor networks
- Automated response protocols

## 📞 Support and Maintenance

### Regular Maintenance Tasks
- Database backup procedures
- Model retraining with new data
- Security patch updates
- Performance monitoring
- Log file rotation

### Contact Information
For technical support and system inquiries, please contact the development team through the official channels.

---

*EcoSound AI Monitor - Protecting Our Forests Through Intelligent Sound Recognition*