# EcoSound AI Monitor - Setup Guide

## 📋 System Requirements

### Server Requirements
- **Operating System**: Windows 10/11, macOS 10.14+, or Linux (Ubuntu 20.04+ recommended)
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **PHP**: Version 7.4 or higher
- **MySQL**: Version 5.7 or higher
- **Python**: Version 3.8 or higher
- **Node.js**: Version 14.0 or higher (for frontend build tools)
- **RAM**: 4GB minimum (8GB recommended)
- **Storage**: 10GB free space minimum

### Client Requirements
- **Browser**: Chrome 80+, Firefox 75+, Safari 13+, Edge 80+
- **Microphone**: For real-time audio monitoring
- **Internet Connection**: Stable broadband connection

## 📦 Installation Steps

### 1. Clone the Repository
```bash
git clone https://github.com/your-repo/ecosound-ai-monitor.git
cd ecosound-ai-monitor
```

### 2. Database Setup

#### Create Database
```sql
CREATE DATABASE ecosound;
```

#### Import Database Schema
```bash
mysql -u root -p ecosound < database.sql
```

#### Configure Database Connection
Edit `config.php` with your database credentials:
```php
<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'ecosound');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
```

### 3. Python Environment Setup

#### Install Python Dependencies
```bash
# Navigate to the ai_model directory
cd ai_model

# Install required packages
pip install -r requirements.txt
```

#### Required Python Packages
- numpy>=1.21.0
- librosa>=0.9.0
- tensorflow>=2.8.0
- scikit-learn>=1.0.0
- flask>=2.0.0
- websockets>=10.0
- matplotlib>=3.5.0
- seaborn>=0.11.0

### 4. Frontend Dependencies

#### Install Node.js Dependencies
```bash
npm install
```

#### Build CSS (if using TailwindCSS)
```bash
npm run build-css
```

### 5. Dataset Preparation

#### Create Dataset Directory Structure
```bash
# From the ai_model directory
mkdir -p dataset/Chainsaw dataset/Gunshot dataset/Explosion dataset/"Heavy Machinery" dataset/"Abnormal Bird Call" dataset/Silence
```

#### Add Training Data
Place audio files (.wav, .mp3, .flac) in the appropriate category folders:
- `dataset/Chainsaw/` - Chainsaw sound samples
- `dataset/Gunshot/` - Gunshot sound samples
- `dataset/Explosion/` - Explosion sound samples
- `dataset/Heavy Machinery/` - Heavy machinery sound samples
- `dataset/Abnormal Bird Call/` - Abnormal bird call samples
- `dataset/Silence/` - Silence/quiet environment samples

### 6. AI Model Training (Optional)

If you want to retrain the model with your own dataset:

```bash
# From the ai_model directory
python model_training.py
```

This will:
1. Load audio files from the dataset directory
2. Extract MFCC and Mel-spectrogram features
3. Train the CNN model
4. Save the trained model as `ecosound_model.h5`
5. Generate training history and confusion matrix visualizations

### 7. Start Services

#### Start WebSocket Server
```bash
# From the ai_model directory
python websocket_server.py
```

The WebSocket server will start on port 8765.

#### Start HTTP API Server (Optional)
```bash
# From the ai_model directory
python http_api.py
```

The HTTP API server will start on port 8767.

### 8. Web Server Configuration

#### Apache Configuration
Ensure your Apache server is configured to serve the project directory. Add the following to your virtual host configuration:

```apache
<VirtualHost *:80>
    DocumentRoot "/path/to/ecosound"
    ServerName ecosound.local
    
    <Directory "/path/to/ecosound">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### Nginx Configuration
```nginx
server {
    listen 80;
    server_name ecosound.local;
    root /path/to/ecosound;
    index index.php index.html;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
    }
}
```

### 9. Hosts File Configuration (Optional)

Add an entry to your hosts file for easier access:
```
127.0.0.1 ecosound.local
```

## ▶️ Running the System

### 1. Start Required Services

Open separate terminal windows and run:

```bash
# Terminal 1: Start WebSocket server
cd ai_model
python websocket_server.py
```

```bash
# Terminal 2: Start HTTP API server (optional)
cd ai_model
python http_api.py
```

```bash
# Terminal 3: Start web server (if not using Apache/Nginx)
php -S localhost:8000
```

### 2. Access the Application

Open your web browser and navigate to:
```
http://localhost/Ecosound
```

Or if using the hosts file configuration:
```
http://ecosound.local
```

### 3. Login to the System

Use the default credentials:
- **Username**: admin
- **Password**: admin123

Or register a new account through the registration page.

## 🔧 Configuration Options

### Environment Variables

Create a `.env` file in the project root for additional configuration:

```env
# Database settings
DB_HOST=localhost
DB_USER=your_username
DB_PASS=your_password
DB_NAME=ecosound

# WebSocket settings
WEBSOCKET_HOST=localhost
WEBSOCKET_PORT=8765

# AI Model settings
MODEL_PATH=ai_model/ecosound_model.h5
CONFIDENCE_THRESHOLD=0.60
```

### Customizing the AI Model

#### Adjust Confidence Threshold
Edit `ai_model/realtime_detection.py`:
```python
# Confidence threshold
CONFIDENCE_THRESHOLD = 0.60  # Change this value
```

#### Modify Rolling Window Size
Edit `ai_model/realtime_detection.py`:
```python
# Rolling window for stabilization
ROLLING_WINDOW_SIZE = 5  # Change this value
```

#### Update Sound Classes
Edit `ai_model/realtime_detection.py`:
```python
# Sound classes for classification
SOUND_CLASSES = [
    "Chainsaw",
    "Gunshot", 
    "Explosion",
    "Heavy Machinery",
    "Abnormal Bird Call",
    "Silence"
]
```

## 🧪 Testing the Installation

### 1. Verify Database Connection
Visit the health check endpoint:
```
http://localhost/Ecosound/api/health.php
```

You should see:
```json
{
  "status": "healthy",
  "timestamp": "2025-01-01 12:42:00",
  "services": {
    "database": "connected",
    "ai_model": "available",
    "web_server": "running"
  }
}
```

### 2. Test WebSocket Connection
Open browser developer tools and test the WebSocket connection:
```javascript
const ws = new WebSocket('ws://localhost:8765');
ws.onopen = () => console.log('Connected');
ws.onmessage = (event) => console.log('Message:', event.data);
```

### 3. Verify Frontend Functionality
1. Navigate to the login page
2. Log in with default credentials
3. Go to the Enhanced Monitoring page
4. Click "Start Monitoring"
5. Grant microphone permissions when prompted
6. Verify audio visualization appears

## 🛠️ Troubleshooting Common Issues

### WebSocket Connection Failed
**Problem**: "WebSocket connection to 'ws://localhost:8765/' failed"
**Solution**: 
1. Verify the WebSocket server is running
2. Check that port 8765 is not blocked by firewall
3. Confirm localhost resolves correctly

### Database Connection Error
**Problem**: "Connection failed: Access denied for user"
**Solution**:
1. Verify database credentials in `config.php`
2. Ensure MySQL service is running
3. Check that the ecosound database exists

### Microphone Access Denied
**Problem**: Browser shows "microphone access denied"
**Solution**:
1. Check browser permissions for microphone access
2. Ensure no other applications are using the microphone
3. Verify system microphone settings

### Python Dependencies Missing
**Problem**: "ModuleNotFoundError" when running Python scripts
**Solution**:
1. Install required packages: `pip install -r ai_model/requirements.txt`
2. Verify Python version is 3.8 or higher
3. Check virtual environment activation

### Model File Not Found
**Problem**: "Model file ecosound_model.h5 not found"
**Solution**:
1. Run model training: `python ai_model/model_training.py`
2. Verify model file exists in ai_model directory
3. Check file permissions

### CSS Not Loading
**Problem**: Website appears unstyled
**Solution**:
1. Run CSS build: `npm run build-css`
2. Verify TailwindCSS is properly configured
3. Check web server static file serving

## 🔒 Security Considerations

### Production Deployment
For production environments:

1. **Use HTTPS**: Configure SSL certificates
2. **Database Security**: Use strong passwords and limit database permissions
3. **Input Validation**: All user inputs are sanitized
4. **Session Security**: Configure secure session settings in php.ini
5. **File Permissions**: Set appropriate file and directory permissions
6. **Regular Updates**: Keep all components updated with security patches

### User Management
- Change default passwords immediately after installation
- Implement two-factor authentication for admin accounts
- Regularly review user accounts and permissions
- Monitor login attempts for suspicious activity

## 📈 Performance Optimization

### Database Optimization
- Add indexes to frequently queried columns
- Regular database maintenance and optimization
- Monitor slow query logs
- Consider database replication for high-traffic scenarios

### Web Server Optimization
- Enable Gzip compression
- Configure browser caching headers
- Use CDN for static assets
- Implement load balancing for multiple servers

### AI Model Optimization
- Use model quantization for faster inference
- Implement model caching
- Consider GPU acceleration for heavy workloads
- Monitor memory usage during processing

## 🔄 Updating the System

### Backup Before Updates
```bash
# Backup database
mysqldump -u root -p ecosound > ecosound_backup.sql

# Backup files
tar -czf ecosound_backup.tar.gz /path/to/ecosound
```

### Update Process
1. Pull latest changes from repository
2. Run database migrations if needed
3. Update Python dependencies: `pip install -r ai_model/requirements.txt --upgrade`
4. Update Node.js dependencies: `npm update`
5. Rebuild frontend assets: `npm run build-css`
6. Restart all services

## 🆘 Support and Maintenance

### Regular Maintenance Tasks
- Database backup (daily)
- Log file rotation (weekly)
- Performance monitoring
- Security updates
- Model retraining with new data

### Monitoring
- Check server logs regularly
- Monitor disk space usage
- Track application performance metrics
- Set up alerting for critical errors

### Contact Support
For technical support, please contact:
- Email: support@ecosound.org
- GitHub Issues: https://github.com/your-repo/ecosound-ai-monitor/issues

---

*EcoSound AI Monitor - Protecting Our Forests Through Intelligent Sound Recognition*