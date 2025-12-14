# EcoSound AI Monitor

A smart environmental monitoring system that uses audio-based AI to detect illegal logging, chainsaw activity, truck movement, explosions, and forest disturbances based solely on sound.

## 🌟 Main Concept

The EcoSound AI Monitor is a real-time environmental protection system that uses:

- 🎧 Audio Sensors / Uploaded Audio
- 🧠 AI/ML Model for Sound Classification
- 🌐 Web Dashboard
- 📊 Reports + Logs
- 💾 MySQL Database

## 📁 Project Structure

```
EcoSound/
├── api/                    # API endpoints
├── assets/                 # CSS, JS, and image files
├── includes/               # Header, footer, and common components
├── views/                  # Dashboard view components
├── ai_model/              # AI/ML model components
├── config.php             # Database configuration
├── database.sql           # Database schema
├── index.php              # Landing page
├── login.php              # User login
├── register.php           # User registration
├── dashboard.php          # Main dashboard
├── logout.php             # User logout
└── README.md              # This file
```

## 🛠️ Setup Instructions

### Prerequisites

- PHP 7.0 or higher
- MySQL 5.6 or higher
- Apache or Nginx web server
- Python 3.6+ (for AI model)
- Modern web browser with Web Audio API support

### Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   ```

2. **Set up the database**
   - Create a MySQL database named `ecosound`
   - Import the `database.sql` file to create tables
   - Update `config.php` with your database credentials

3. **Configure the web server**
   - Point your web server to the project directory
   - Ensure URL rewriting is enabled

4. **Set up the AI model**
   - Install Python dependencies: `pip install -r ai_model/realtime_requirements.txt`
   - Run the real-time monitoring servers: `python ai_model/start_servers.py`
   
5. **Set up Google Sign-In (Optional)**
   - Follow the instructions in [GOOGLE_SIGN_IN_SETUP.md](GOOGLE_SIGN_IN_SETUP.md)
   - Update `config_google.php` with your Google OAuth credentials
   
6. **Set up WebSocket Server for Real-Time Monitoring**
   - Follow the instructions in [WEBSOCKET_SERVER_SETUP.md](WEBSOCKET_SERVER_SETUP.md)
   - Start the WebSocket server before using the Enhanced Monitoring feature
   
7. **Access the application**
   - Open your browser to `http://localhost/Ecosound/dashboard.php`
   - Navigate to "Enhanced Monitoring" tab
   - Click "Start Monitoring" to begin real-time detection

## 🐛 Recent Fixes

See [FIXES_SUMMARY.md](FIXES_SUMMARY.md) for information about recent bug fixes including:
- Google Sign-In configuration issues
- WebSocket connection problems
- Dependency management improvements

## 🗄️ Database Schema

The system uses four main tables:

1. **users** - Store user information (admins and rangers)
2. **sound_events** - Log all detected sounds with confidence scores
3. **sensors** - Track sensor locations and status
4. **alerts** - Store alert information for dangerous events

## 🧠 AI/ML Model

The sound classification model uses a Convolutional Neural Network (CNN) trained on audio spectrograms. The model focuses EXCLUSIVELY on illegal activity sounds:

- Chainsaw sounds (illegal logging)
- Gunshots (illegal hunting)
- Explosion or blasting (illegal mining)
- Heavy machinery (backhoe, bulldozer, excavator)
- Abnormal bird calls (rare or danger-alert bird sounds)

All other sounds are filtered out to reduce false positives.

### Gemini AI Integration

The system now includes Google's Gemini AI for enhanced contextual analysis of detected sounds:

- Environmental threat assessment
- Recommended actions for authorities
- Ecological impact evaluation
- Monitoring suggestions

See [GEMINI_INTEGRATION.md](GEMINI_INTEGRATION.md) for setup instructions.

## 🌐 Web Application Features

### Public Pages
- Landing page with project information
- User registration and login

### Dashboard Features
- Live monitoring with real-time updates
- Sound events logs with filtering
- Analytics and reporting with charts
- Audio file upload for testing
- User account management
- Admin panel for user management (admin only)

## 🔒 User Roles

1. **Admin**
   - Full access to all system features
   - User management
   - System configuration

2. **Forest Ranger**
   - Monitoring dashboard
   - View reports and analytics
   - Upload and test audio files

## 🚀 System Flow

1. User logs in to the system
2. Dashboard loads Live Monitoring widget
3. AI service sends latest detection every few seconds
4. If illegal sound detected → store to MySQL
5. Alerts appear on dashboard
6. User can view logs & analytics
7. Admin can manage users

## 📝 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 🤝 Contributing

Contributions are welcome! Please read our contributing guidelines before submitting pull requests.

## 📧 Contact

For questions or support, please contact the development team.