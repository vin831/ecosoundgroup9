# EcoSound AI Monitor - Deployment Guide

## Overview
This guide provides step-by-step instructions for deploying the EcoSound AI Monitor system in a production environment.

## Prerequisites

### System Requirements
- **Operating System**: Linux (Ubuntu 20.04 LTS recommended), Windows Server 2019+, or macOS 10.15+
- **RAM**: Minimum 8GB, Recommended 16GB
- **Storage**: Minimum 50GB free disk space
- **CPU**: Minimum 4 cores, Recommended 8 cores

### Software Dependencies
1. **Web Server**: Apache 2.4+ or NGINX 1.18+
2. **Database**: MySQL 8.0+ or MariaDB 10.5+
3. **PHP**: Version 8.0+
4. **Python**: Version 3.8+
5. **Node.js**: Version 14+ (for frontend asset compilation)

## Installation Steps

### 1. Web Server Setup

#### Apache Configuration
```apache
<VirtualHost *:80>
    ServerName ecosound.local
    DocumentRoot /var/www/ecosound
    
    <Directory /var/www/ecosound>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/ecosound_error.log
    CustomLog ${APACHE_LOG_DIR}/ecosound_access.log combined
</VirtualHost>
```

#### NGINX Configuration
```nginx
server {
    listen 80;
    server_name ecosound.local;
    root /var/www/ecosound;
    index index.php index.html;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
    }
    
    location ~ /\.ht {
        deny all;
    }
}
```

### 2. Database Setup

#### Install MySQL/MariaDB
```bash
# Ubuntu/Debian
sudo apt update
sudo apt install mysql-server

# CentOS/RHEL
sudo yum install mariadb-server
```

#### Create Database and User
```sql
CREATE DATABASE ecosound;
CREATE USER 'ecosound_user'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON ecosound.* TO 'ecosound_user'@'localhost';
FLUSH PRIVILEGES;
```

#### Import Database Schema
```bash
mysql -u ecosound_user -p ecosound < database.sql
```

### 3. PHP Configuration

#### Install PHP and Extensions
```bash
# Ubuntu/Debian
sudo apt install php php-mysql php-json php-mbstring php-xml php-curl

# CentOS/RHEL
sudo yum install php php-mysql php-json php-mbstring php-xml php-curl
```

#### Configure PHP Settings
Edit `php.ini`:
```ini
; Increase upload limits for audio files
upload_max_filesize = 64M
post_max_size = 64M
max_execution_time = 300
memory_limit = 512M
```

### 4. Python AI Engine Setup

#### Install Python Dependencies
```bash
cd ai_model
pip install -r requirements.txt
```

#### Required Python Packages
- tensorflow or torch (for neural networks)
- librosa (audio processing)
- numpy (numerical computing)
- scipy (scientific computing)
- scikit-learn (machine learning utilities)

#### Train/Create Models
```bash
# For initial setup, you might use pre-trained models
# or train your own using provided scripts
python train_model.py --dataset /path/to/audio/dataset
```

### 5. Application Deployment

#### Clone Repository
```bash
git clone https://github.com/your-repo/ecosound.git /var/www/ecosound
cd /var/www/ecosound
```

#### Configure Environment
Copy and edit the configuration file:
```bash
cp config.example.php config.php
nano config.php
```

Update database credentials:
```php
<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'ecosound_user');
define('DB_PASS', 'secure_password');
define('DB_NAME', 'ecosound');
?>
```

#### Set File Permissions
```bash
# Set ownership to web server user
sudo chown -R www-data:www-data /var/www/ecosound

# Set appropriate permissions
sudo chmod -R 755 /var/www/ecosound
sudo chmod -R 644 /var/www/ecosound/*.php
```

### 6. Frontend Asset Compilation

#### Install Node.js Dependencies
```bash
npm install
```

#### Compile CSS with Tailwind
```bash
npx tailwindcss -i ./assets/css/input.css -o ./assets/css/style.css --watch
```

For production builds:
```bash
npx tailwindcss -i ./assets/css/input.css -o ./assets/css/style.css --minify
```

### 7. AI Service Configuration

#### Create Systemd Service for AI Engine
Create `/etc/systemd/system/ecosound-ai.service`:
```ini
[Unit]
Description=EcoSound AI Detection Service
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/ecosound/ai_model
ExecStart=/usr/bin/python3 chainsaw_detector.py --realtime
Restart=always
RestartSec=3

[Install]
WantedBy=multi-user.target
```

Enable and start the service:
```bash
sudo systemctl enable ecosound-ai.service
sudo systemctl start ecosound-ai.service
```

### 8. SSL Certificate (Recommended)

#### Using Let's Encrypt
```bash
# Install Certbot
sudo apt install certbot python3-certbot-apache

# Obtain certificate
sudo certbot --apache -d ecosound.yourdomain.com
```

## Configuration Files

### Main Configuration (`config.php`)
```php
<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'ecosound_user');
define('DB_PASS', 'secure_password');
define('DB_NAME', 'ecosound');

// AI Service configuration
define('AI_SERVICE_URL', 'http://localhost:5000');

// Audio processing settings
define('AUDIO_CHUNK_SIZE', 1024);
define('SAMPLE_RATE', 22050);
?>
```

### AI Model Configuration (`ai_model/config.py`)
```python
# Audio processing parameters
SAMPLE_RATE = 22050
N_FFT = 2048
HOP_LENGTH = 512
N_MELS = 128

# Model parameters
CONFIDENCE_THRESHOLD = 0.90
DUAL_VERIFICATION_WINDOW = 3  # seconds
MIN_DETECTIONS = 3

# Classes
SOUND_CLASSES = [
    "Chainsaw",
    "Truck",
    "Gunshot",
    "Explosion",
    "Axe Chopping",
    "Motorcycle",
    "Helicopter",
    "Birds",
    "Wind",
    "Rain",
    "Insects",
    "Human Voice",
    "Normal Ambient"
]
```

## Security Hardening

### 1. Firewall Configuration
```bash
# UFW example
sudo ufw allow ssh
sudo ufw allow 'Apache Full'
sudo ufw enable
```

### 2. Database Security
- Disable remote root access
- Use strong passwords
- Regular backups
- Limit database user privileges

### 3. PHP Security
```ini
; Disable dangerous functions
disable_functions = exec,passthru,shell_exec,system,proc_open,popen

; Hide PHP version
expose_php = Off

; Log errors instead of displaying
log_errors = On
display_errors = Off
```

### 4. File Upload Security
- Validate file types
- Limit file sizes
- Store uploads outside web root
- Scan uploaded files for malware

## Performance Optimization

### 1. Database Optimization
- Add indexes to frequently queried columns
- Enable query cache
- Optimize slow queries
- Regular database maintenance

### 2. Web Server Tuning
- Enable compression (gzip)
- Configure caching headers
- Use CDN for static assets
- Optimize worker processes

### 3. PHP Optimization
- Enable OPcache
- Use PHP-FPM
- Tune memory limits
- Profile slow scripts

### 4. AI Engine Optimization
- Use GPU acceleration if available
- Optimize model inference
- Implement batching for processing
- Cache frequent predictions

## Monitoring and Maintenance

### 1. Health Checks
Create a health check endpoint at `/api/health.php`:
```php
<?php
header('Content-Type: application/json');

$checks = [
    'database' => checkDatabase(),
    'ai_service' => checkAIService(),
    'disk_space' => checkDiskSpace(),
    'memory' => checkMemory()
];

function checkDatabase() {
    // Implementation
}

function checkAIService() {
    // Implementation
}

function checkDiskSpace() {
    // Implementation
}

function checkMemory() {
    // Implementation
}

echo json_encode([
    'status' => array_product(array_column($checks, 'status')) ? 'healthy' : 'degraded',
    'checks' => $checks
]);
?>
```

### 2. Log Management
- Rotate logs regularly
- Monitor error logs
- Set up alerting for critical errors
- Centralize logs for multi-server setups

### 3. Backup Strategy
- Daily database backups
- Weekly full system backups
- Offsite backup storage
- Regular restore testing

## Troubleshooting

### Common Issues

1. **Database Connection Failed**
   - Check database credentials in `config.php`
   - Verify MySQL service is running
   - Confirm database user permissions

2. **AI Service Not Responding**
   - Check systemd service status
   - Review AI service logs
   - Verify Python dependencies

3. **Permission Denied Errors**
   - Check file ownership and permissions
   - Verify web server user has access
   - Ensure upload directories are writable

4. **Slow Performance**
   - Profile database queries
   - Check system resource usage
   - Optimize AI model inference
   - Enable caching mechanisms

### Support Resources
- Project documentation: [docs.ecosound.org](https://docs.ecosound.org)
- Community forum: [forum.ecosound.org](https://forum.ecosound.org)
- Issue tracker: [github.com/ecosound/issues](https://github.com/ecosound/issues)
- Commercial support: support@ecosound.org

## Updates and Upgrades

### Version Upgrade Process
1. Backup current installation
2. Review release notes for breaking changes
3. Update codebase
4. Run database migrations
5. Update dependencies
6. Test functionality
7. Deploy to production

### Patch Management
- Subscribe to security advisories
- Regularly update dependencies
- Test patches in staging environment
- Maintain rollback procedures

## Scaling Considerations

### Horizontal Scaling
- Load balancer for web servers
- Database replication for read scaling
- Multiple AI processing nodes
- CDN for static assets

### Vertical Scaling
- Increase server resources
- Optimize database queries
- Improve AI model efficiency
- Implement caching layers

This deployment guide provides a comprehensive foundation for setting up the EcoSound AI Monitor system. Always test changes in a staging environment before applying them to production.