# Deployment Guide

## 🚀 Overview

This guide provides detailed instructions for deploying the EcoSound AI Monitor system to various environments including cloud platforms, on-premises servers, and containerized deployments.

## 🎯 Deployment Options

1. **Cloud Deployment** (Recommended)
   - AWS, Google Cloud, Azure
   - Heroku, DigitalOcean, etc.

2. **Container Deployment**
   - Docker containers
   - Kubernetes orchestration

3. **Traditional Deployment**
   - Bare metal or virtual machines
   - Direct server installation

## ☁️ Cloud Deployment

### AWS Deployment

#### 1. Prerequisites
- AWS account
- AWS CLI configured
- Elastic Beanstalk CLI installed

#### 2. Prepare Application
```bash
# Build frontend
cd frontend
npm run build

# Create deployment package
zip -r ../ecosound-deployment.zip . -x "node_modules/*" "*.git/*"
```

#### 3. Deploy to Elastic Beanstalk
```bash
# Initialize EB application
eb init

# Create environment and deploy
eb create ecosound-env
eb deploy
```

#### 4. Configure Environment
- Set environment variables in EB console
- Configure load balancer if needed
- Set up SSL certificate

#### 5. Database Setup
- Use Amazon DocumentDB or MongoDB Atlas
- Configure connection string in environment variables

#### 6. Monitoring
- Enable CloudWatch logging
- Set up alarms for CPU/memory usage
- Configure auto-scaling policies

### Google Cloud Deployment

#### 1. Prerequisites
- Google Cloud account
- Google Cloud SDK installed
- Project created in Google Cloud Console

#### 2. Deploy to App Engine
```bash
# Create app.yaml
cat > app.yaml << EOF
runtime: nodejs16
env_variables:
  MONGODB_URI: your_mongodb_uri
  TWILIO_ACCOUNT_SID: your_twilio_sid
  TWILIO_AUTH_TOKEN: your_twilio_token
  TWILIO_PHONE_NUMBER: your_twilio_number
EOF

# Deploy application
gcloud app deploy
```

#### 3. Database Setup
- Use Google Cloud Firestore or MongoDB Atlas
- Configure connection in app.yaml

#### 4. Custom Domain
```bash
# Add custom domain
gcloud app domain-mappings create yourdomain.com
```

### Heroku Deployment

#### 1. Prerequisites
- Heroku account
- Heroku CLI installed

#### 2. Deploy Application
```bash
# Login to Heroku
heroku login

# Create Heroku app
heroku create ecosound-monitor

# Set buildpacks
heroku buildpacks:set heroku/nodejs

# Deploy code
git push heroku main
```

#### 3. Configure Environment Variables
```bash
# Set environment variables
heroku config:set MONGODB_URI=your_mongodb_uri
heroku config:set TWILIO_ACCOUNT_SID=your_twilio_sid
heroku config:set TWILIO_AUTH_TOKEN=your_twilio_token
heroku config:set TWILIO_PHONE_NUMBER=your_twilio_number
heroku config:set JWT_SECRET=your_jwt_secret
```

#### 4. Add-on Services
- Use MongoDB Atlas for database
- Configure Twilio add-on for communications

## 🐳 Container Deployment

### Docker Deployment

#### 1. Create Dockerfile
```dockerfile
# Backend Dockerfile
FROM node:16-alpine

WORKDIR /app

# Copy package files
COPY backend/package*.json ./
RUN npm ci --only=production

# Copy application code
COPY backend/. .

# Expose port
EXPOSE 5000

# Start application
CMD ["npm", "start"]
```

#### 2. Frontend Dockerfile
```dockerfile
# Frontend Dockerfile
FROM node:16-alpine as build

WORKDIR /app

# Copy frontend files
COPY frontend/package*.json ./
RUN npm ci

# Copy source code
COPY frontend/. .

# Build application
RUN npm run build

# Production stage
FROM nginx:alpine

# Copy build files
COPY --from=build /app/dist /usr/share/nginx/html

# Copy nginx configuration
COPY nginx.conf /etc/nginx/nginx.conf

# Expose port
EXPOSE 80

# Start nginx
CMD ["nginx", "-g", "daemon off;"]
```

#### 3. Docker Compose
```yaml
version: '3.8'

services:
  backend:
    build:
      context: .
      dockerfile: Dockerfile.backend
    ports:
      - "5000:5000"
    environment:
      - MONGODB_URI=mongodb://mongo:27017/ecosound
      - TWILIO_ACCOUNT_SID=your_twilio_sid
      - TWILIO_AUTH_TOKEN=your_twilio_token
      - TWILIO_PHONE_NUMBER=your_twilio_number
    depends_on:
      - mongo

  frontend:
    build:
      context: .
      dockerfile: Dockerfile.frontend
    ports:
      - "80:80"
    depends_on:
      - backend

  mongo:
    image: mongo:5.0
    ports:
      - "27017:27017"
    volumes:
      - mongo_data:/data/db

volumes:
  mongo_data:
```

#### 4. Build and Run
```bash
# Build images
docker-compose build

# Start services
docker-compose up -d

# View logs
docker-compose logs -f
```

### Kubernetes Deployment

#### 1. Create Kubernetes Manifests

**Deployment YAML:**
```yaml
apiVersion: apps/v1
kind: Deployment
metadata:
  name: ecosound-backend
spec:
  replicas: 3
  selector:
    matchLabels:
      app: ecosound-backend
  template:
    metadata:
      labels:
        app: ecosound-backend
    spec:
      containers:
      - name: backend
        image: your-registry/ecosound-backend:latest
        ports:
        - containerPort: 5000
        env:
        - name: MONGODB_URI
          valueFrom:
            secretKeyRef:
              name: ecosound-secrets
              key: mongodb-uri
        - name: TWILIO_ACCOUNT_SID
          valueFrom:
            secretKeyRef:
              name: ecosound-secrets
              key: twilio-account-sid
        resources:
          requests:
            memory: "256Mi"
            cpu: "250m"
          limits:
            memory: "512Mi"
            cpu: "500m"
---
apiVersion: v1
kind: Service
metadata:
  name: ecosound-backend-service
spec:
  selector:
    app: ecosound-backend
  ports:
  - protocol: TCP
    port: 5000
    targetPort: 5000
  type: ClusterIP
```

#### 2. Deploy to Cluster
```bash
# Apply manifests
kubectl apply -f deployment.yaml

# Check deployment status
kubectl get deployments

# View pod logs
kubectl logs -l app=ecosound-backend
```

## 🏢 Traditional Deployment

### Ubuntu Server Setup

#### 1. Install Prerequisites
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install Node.js
curl -fsSL https://deb.nodesource.com/setup_16.x | sudo -E bash -
sudo apt-get install -y nodejs

# Install MongoDB
wget -qO - https://www.mongodb.org/static/pgp/server-5.0.asc | sudo apt-key add -
echo "deb [ arch=amd64,arm64 ] https://repo.mongodb.org/apt/ubuntu focal/mongodb-org/5.0 multiverse" | sudo tee /etc/apt/sources.list.d/mongodb-org-5.0.list
sudo apt update
sudo apt install -y mongodb-org

# Start MongoDB
sudo systemctl start mongod
sudo systemctl enable mongod
```

#### 2. Deploy Application
```bash
# Clone repository
git clone https://github.com/yourusername/ecosound-ai-monitor.git
cd ecosound-ai-monitor

# Install backend dependencies
cd backend
npm install --production

# Install frontend dependencies and build
cd ../frontend
npm install --production
npm run build

# Configure environment
cat > .env << EOF
MONGODB_URI=mongodb://localhost:27017/ecosound
TWILIO_ACCOUNT_SID=your_twilio_sid
TWILIO_AUTH_TOKEN=your_twilio_token
TWILIO_PHONE_NUMBER=your_twilio_number
JWT_SECRET=your_jwt_secret
PORT=5000
EOF
```

#### 3. Set Up Process Manager
```bash
# Install PM2
sudo npm install -g pm2

# Start application
pm2 start backend/server.js --name ecosound-backend

# Set up auto-restart
pm2 startup
pm2 save
```

#### 4. Configure Web Server
```nginx
# /etc/nginx/sites-available/ecosound
server {
    listen 80;
    server_name yourdomain.com;

    # Frontend static files
    location / {
        root /path/to/ecosound-ai-monitor/frontend/dist;
        try_files $uri $uri/ /index.html;
    }

    # Backend API
    location /api/ {
        proxy_pass http://localhost:5000;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection 'upgrade';
        proxy_set_header Host $host;
        proxy_cache_bypass $http_upgrade;
    }
}
```

#### 5. SSL Certificate
```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx

# Obtain SSL certificate
sudo certbot --nginx -d yourdomain.com
```

## ⚙️ Configuration

### Environment Variables

Required environment variables:

| Variable | Description | Example |
|----------|-------------|---------|
| MONGODB_URI | MongoDB connection string | mongodb://localhost:27017/ecosound |
| TWILIO_ACCOUNT_SID | Twilio Account SID | ACXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX |
| TWILIO_AUTH_TOKEN | Twilio Auth Token | your_auth_token |
| TWILIO_PHONE_NUMBER | Twilio phone number | +1234567890 |
| JWT_SECRET | Secret for JWT tokens | your_jwt_secret |
| PORT | Server port | 5000 |

### Database Migration

For production deployments, run database migrations:

```bash
# Run migration script
cd backend
node scripts/migrate.js
```

## 🔒 Security Configuration

### SSL/TLS Setup

1. **Obtain SSL Certificate**
   - Use Let's Encrypt for free certificates
   - Purchase commercial certificates for production

2. **Configure HTTPS**
   ```nginx
   server {
       listen 443 ssl;
       ssl_certificate /path/to/certificate.crt;
       ssl_certificate_key /path/to/private.key;
       
       # Security headers
       add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
       add_header X-Frame-Options DENY;
       add_header X-Content-Type-Options nosniff;
   }
   ```

### Firewall Configuration

```bash
# Ubuntu firewall setup
sudo ufw enable
sudo ufw allow ssh
sudo ufw allow 'Nginx Full'
sudo ufw allow 5000/tcp  # Backend API (if exposed directly)
```

### Security Headers

Configure in web server:

```nginx
# Security headers
add_header X-Frame-Options "SAMEORIGIN" always;
add_header X-XSS-Protection "1; mode=block" always;
add_header X-Content-Type-Options "nosniff" always;
add_header Referrer-Policy "no-referrer-when-downgrade" always;
add_header Content-Security-Policy "default-src 'self' http: https: data: blob: 'unsafe-inline'" always;
```

## 📊 Monitoring and Logging

### Application Monitoring

#### 1. Set up logging
```javascript
// Backend logging configuration
const winston = require('winston');

const logger = winston.createLogger({
  level: 'info',
  format: winston.format.combine(
    winston.format.timestamp(),
    winston.format.json()
  ),
  transports: [
    new winston.transports.File({ filename: 'logs/error.log', level: 'error' }),
    new winston.transports.File({ filename: 'logs/combined.log' })
  ]
});
```

#### 2. Health Checks
```javascript
// Health check endpoint
app.get('/health', async (req, res) => {
  try {
    // Check database connection
    await mongoose.connection.db.admin().ping();
    
    // Check Twilio (optional)
    // Check other dependencies
    
    res.status(200).json({
      status: 'healthy',
      timestamp: new Date().toISOString(),
      version: process.env.npm_package_version
    });
  } catch (error) {
    res.status(500).json({
      status: 'unhealthy',
      error: error.message
    });
  }
});
```

### Infrastructure Monitoring

#### 1. System Metrics
- CPU usage
- Memory usage
- Disk space
- Network I/O

#### 2. Application Metrics
- Response times
- Error rates
- Throughput
- Active connections

#### 3. Database Metrics
- Connection pool usage
- Query performance
- Storage utilization

## 🔄 Backup and Recovery

### Database Backup

#### 1. Automated Backups
```bash
# MongoDB backup script
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mongodump --db ecosound --out /backup/ecosound_$DATE

# Compress backup
tar -czf /backup/ecosound_$DATE.tar.gz /backup/ecosound_$DATE

# Remove old backups (keep last 7 days)
find /backup -name "ecosound_*" -mtime +7 -delete
```

#### 2. Schedule Backups
```bash
# Add to crontab
0 2 * * * /backup/backup_script.sh
```

### Disaster Recovery

#### 1. Recovery Plan
1. Restore database from latest backup
2. Deploy application code
3. Configure environment variables
4. Test system functionality

#### 2. Recovery Script
```bash
#!/bin/bash
# Recovery script
echo "Starting EcoSound recovery..."

# Stop application
pm2 stop ecosound-backend

# Restore database
mongorestore --db ecosound /backup/latest/ecosound/

# Start application
pm2 start ecosound-backend

echo "Recovery completed"
```

## 📈 Scaling

### Horizontal Scaling

#### 1. Load Balancing
```nginx
# Nginx load balancer configuration
upstream backend {
    server backend1:5000;
    server backend2:5000;
    server backend3:5000;
}

server {
    listen 80;
    
    location /api/ {
        proxy_pass http://backend;
    }
}
```

#### 2. Session Management
- Use JWT tokens for stateless authentication
- Store session data in database or cache

### Vertical Scaling

#### 1. Resource Allocation
- Increase CPU and memory allocation
- Optimize database indexes
- Implement caching strategies

#### 2. Database Optimization
- Use database connection pooling
- Implement read replicas for heavy read workloads
- Optimize frequently used queries

## 🛠️ Maintenance

### Regular Maintenance Tasks

#### 1. Update Dependencies
```bash
# Check for outdated packages
npm outdated

# Update packages
npm update

# Audit security vulnerabilities
npm audit
```

#### 2. Clean Up Logs
```bash
# Rotate logs
logrotate /etc/logrotate.d/ecosound

# Clean old log files
find /var/log/ecosound -name "*.log" -mtime +30 -delete
```

#### 3. Database Maintenance
```bash
# Compact MongoDB
mongo ecosound --eval "db.runCommand({ compact: 'collection_name' })"

# Rebuild indexes
mongo ecosound --eval "db.collection_name.reIndex()"
```

### Monitoring Scripts

#### 1. System Health Check
```bash
#!/bin/bash
# health_check.sh
echo "Checking system health..."

# Check disk space
DISK_USAGE=$(df / | tail -1 | awk '{print $5}' | sed 's/%//')
if [ $DISK_USAGE -gt 90 ]; then
    echo "WARNING: Disk usage is ${DISK_USAGE}%"
fi

# Check memory usage
MEMORY_USAGE=$(free | grep Mem | awk '{printf("%.0f", $3/$2 * 100.0)}')
if [ $MEMORY_USAGE -gt 80 ]; then
    echo "WARNING: Memory usage is ${MEMORY_USAGE}%"
fi

echo "Health check completed"
```

## 🆘 Troubleshooting

### Common Deployment Issues

#### 1. Application Won't Start
```bash
# Check PM2 logs
pm2 logs ecosound-backend

# Check system logs
journalctl -u ecosound-backend

# Verify environment variables
printenv | grep MONGO
```

#### 2. Database Connection Failed
```bash
# Check MongoDB status
sudo systemctl status mongod

# Test database connection
mongo --eval "db.stats()" ecosound

# Check firewall rules
sudo ufw status
```

#### 3. SSL Certificate Issues
```bash
# Check certificate expiration
openssl x509 -in /path/to/certificate.crt -text -noout | grep "Not After"

# Renew certificate
sudo certbot renew
```

### Performance Issues

#### 1. Slow Response Times
- Check system resources (CPU, memory, disk I/O)
- Profile application code for bottlenecks
- Optimize database queries
- Implement caching

#### 2. High Memory Usage
- Check for memory leaks in application code
- Adjust Node.js memory limits
- Optimize data processing algorithms
- Implement proper garbage collection

This deployment guide provides comprehensive instructions for deploying the EcoSound AI Monitor system in various environments. Follow the appropriate sections based on your deployment target and infrastructure requirements.