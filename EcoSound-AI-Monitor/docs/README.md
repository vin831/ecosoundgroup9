# EcoSound AI Monitor

Real-time environmental sound detection system for identifying illegal logging activities using machine learning.

## 🌲 System Overview

EcoSound AI Monitor is a browser-based real-time environmental threat detector that uses machine learning and audio classification to detect illegal logging activities in forests. The system listens through a microphone, performs reliable real-time inference, and triggers alerts automatically when threats are detected.

## 🔊 Key Features

### Primary Detection Targets
- Chainsaw sounds
- Heavy-duty logging trucks
- Tree falling/impact sounds
- Excavators/bulldozers
- Wood chopping

### Anti-False-Positive Protection
- Ignores silence, ambient noise (wind, birds, insects), and people talking
- Uses audio buffering (1-2 seconds smoothing)
- Implements confidence threshold of 0.90-0.97
- Only displays "No Threat Detected" when confidence < 90%

### Alert System
- Real-time alerts via SMS, phone calls, and in-app notifications
- Location tracking with GPS/IP geolocation
- Map visualization with threat markers
- Local network emergency communication using WebRTC

## 🧠 Technology Stack

### Frontend
- React.js with Vite
- TailwindCSS for styling
- Web Audio API for audio processing
- TensorFlow.js for browser-based ML
- WebRTC/WebSockets for real-time communication
- Leaflet.js for mapping

### Backend
- Node.js with Express
- MongoDB for data storage
- Socket.IO for WebSocket communication
- Twilio API for SMS/call notifications

### AI/ML
- TensorFlow.js for browser-based sound classification
- Mel Spectrogram + 1D CNN for custom detection
- Real-time spectrogram processing
- Extremely low latency (<100ms)

## 🚀 Getting Started

### Prerequisites
- Node.js (v16 or higher)
- MongoDB
- Twilio account (for SMS/call alerts)

### Installation

1. Clone the repository:
```bash
git clone https://github.com/yourusername/ecosound-ai-monitor.git
cd ecosound-ai-monitor
```

2. Install backend dependencies:
```bash
cd backend
npm install
```

3. Install frontend dependencies:
```bash
cd ../frontend
npm install
```

4. Configure environment variables:
```bash
# Backend .env file
MONGODB_URI=your_mongodb_connection_string
TWILIO_ACCOUNT_SID=your_twilio_account_sid
TWILIO_AUTH_TOKEN=your_twilio_auth_token
TWILIO_PHONE_NUMBER=your_twilio_phone_number
```

5. Start the development servers:
```bash
# Terminal 1 - Backend
cd backend
npm run dev

# Terminal 2 - Frontend
cd frontend
npm run dev
```

6. Open your browser to http://localhost:3000

## 📡 API Documentation

### Authentication
- `POST /api/auth/login` - User login
- `POST /api/auth/register` - User registration
- `POST /api/auth/logout` - User logout

### Sound Detection
- `POST /api/detection/analyze` - Analyze audio data
- `GET /api/detection/status` - Get detection system status

### Alerts
- `GET /api/alerts` - Get alert logs
- `POST /api/alerts/send` - Send alert

### Devices
- `GET /api/devices` - Get registered devices
- `POST /api/devices/register` - Register new device

## 🎯 Detection Logic

The system implements the following detection logic:

1. Audio is captured from the microphone in real-time
2. Audio is processed using Mel Spectrograms
3. A 1D CNN model classifies the sound
4. Only results with confidence ≥ 95% are considered threats
5. Detections must remain stable for at least 1 second
6. Alerts are triggered automatically for verified threats

## 🗺️ Location Tracking

- GPS for mobile devices
- IP geolocation as fallback for desktop
- Threat locations displayed on interactive map
- Device registration with assigned sectors

## 🚨 Alert Mechanisms

When a threat is detected:
1. Sound alert popup appears
2. SMS/call sent to 09953999137 (configurable)
3. Coordinates sent to monitoring dashboard
4. Detection log saved to database
5. Screen flashes red warning

## 📱 User Roles

- **Admin**: Full system access, device management, user management
- **Ranger**: Monitoring access, alert response
- **Monitor**: View-only dashboard access

## 🛡️ Security

- JWT-based authentication
- Role-based access control
- Encrypted communication (HTTPS/WSS)
- Secure API endpoints

## 🧪 Testing

Run tests with:
```bash
npm test
```

## 📦 Deployment

Build for production:
```bash
npm run build
```

Deploy using your preferred hosting platform (AWS, Heroku, DigitalOcean, etc.)

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a pull request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 🙏 Acknowledgments

- TensorFlow.js team for browser-based ML capabilities
- Twilio for communication APIs
- Leaflet.js for mapping functionality
- All contributors to this project