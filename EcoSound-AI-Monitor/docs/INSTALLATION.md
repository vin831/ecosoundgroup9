# Installation Guide

## 📋 Prerequisites

Before installing EcoSound AI Monitor, ensure you have the following software installed:

1. **Node.js** (v16 or higher)
   - Download from [nodejs.org](https://nodejs.org/)
   - Verify installation: `node --version` and `npm --version`

2. **MongoDB**
   - Download from [mongodb.com](https://www.mongodb.com/try/download/community)
   - Or sign up for MongoDB Atlas for cloud hosting
   - Ensure MongoDB service is running

3. **Git** (optional but recommended)
   - Download from [git-scm.com](https://git-scm.com/)

4. **Twilio Account** (for SMS/call alerts)
   - Sign up at [twilio.com](https://www.twilio.com/)
   - Get your Account SID, Auth Token, and a Twilio phone number

## 🚀 Installation Steps

### 1. Clone or Download the Repository

```bash
git clone https://github.com/yourusername/ecosound-ai-monitor.git
cd ecosound-ai-monitor
```

Or download the ZIP file and extract it.

### 2. Backend Setup

Navigate to the backend directory:
```bash
cd backend
```

Install dependencies:
```bash
npm install
```

Create a `.env` file in the backend directory with the following content:
```env
# MongoDB Configuration
MONGODB_URI=mongodb://localhost:27017/ecosound
# Or for MongoDB Atlas:
# MONGODB_URI=mongodb+srv://username:password@cluster.mongodb.net/ecosound

# Twilio Configuration
TWILIO_ACCOUNT_SID=your_account_sid_here
TWILIO_AUTH_TOKEN=your_auth_token_here
TWILIO_PHONE_NUMBER=your_twilio_phone_number_here

# Server Configuration
PORT=5000
JWT_SECRET=your_jwt_secret_here
```

### 3. Frontend Setup

Navigate to the frontend directory:
```bash
cd ../frontend
```

Install dependencies:
```bash
npm install
```

### 4. AI Model Setup

The TensorFlow.js model files should be placed in the `ai-model` directory. For production use, you would train and export your model following TensorFlow.js guidelines.

For development purposes, the system includes a simulation model that generates random detections.

## ▶️ Running the Application

### Development Mode

Open two terminal windows:

**Terminal 1 - Backend:**
```bash
cd backend
npm run dev
```

**Terminal 2 - Frontend:**
```bash
cd frontend
npm run dev
```

The frontend will be available at http://localhost:3000 and the backend API at http://localhost:5000.

### Production Mode

Build the frontend:
```bash
cd frontend
npm run build
```

Start the backend (which will serve the frontend):
```bash
cd ../backend
npm start
```

The application will be available at http://localhost:5000.

## 🔧 Configuration

### Environment Variables

#### Backend (.env)
| Variable | Description | Example |
|----------|-------------|---------|
| MONGODB_URI | MongoDB connection string | mongodb://localhost:27017/ecosound |
| TWILIO_ACCOUNT_SID | Twilio Account SID | ACXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX |
| TWILIO_AUTH_TOKEN | Twilio Auth Token | your_auth_token |
| TWILIO_PHONE_NUMBER | Twilio phone number | +1234567890 |
| PORT | Server port | 5000 |
| JWT_SECRET | Secret for JWT tokens | your_jwt_secret |

#### Frontend (Vite environment)
The frontend uses Vite's proxy feature to forward API requests to the backend during development.

## 🔍 Troubleshooting

### Common Issues

1. **Port already in use**
   - Change the PORT in `.env` file
   - Or kill the process using the port:
     ```bash
     # On Windows
     netstat -ano | findstr :5000
     taskkill /PID <pid> /F
     
     # On macOS/Linux
     lsof -i :5000
     kill -9 <pid>
     ```

2. **MongoDB connection failed**
   - Ensure MongoDB is running
   - Check the MONGODB_URI in `.env`
   - Verify network connectivity if using MongoDB Atlas

3. **Twilio authentication failed**
   - Verify TWILIO_ACCOUNT_SID and TWILIO_AUTH_TOKEN
   - Ensure your Twilio account has sufficient credits

4. **Frontend not connecting to backend**
   - Check that both servers are running
   - Verify the proxy configuration in `vite.config.js`

### Logs

- Backend logs are printed to the terminal
- Frontend logs can be viewed in the browser's developer console (F12)

## 🧪 Testing

Run backend tests:
```bash
cd backend
npm test
```

Run frontend tests:
```bash
cd frontend
npm test
```

## 📦 Deployment

### Deploying to a Server

1. Build the frontend:
   ```bash
   cd frontend
   npm run build
   ```

2. Copy the `dist` folder to your server

3. Set up the backend as a service:
   ```bash
   cd backend
   npm start
   ```

### Deploying to Cloud Platforms

#### Heroku
1. Create a Heroku app
2. Set environment variables in Heroku dashboard
3. Deploy using Git:
   ```bash
   heroku git:remote -a your-app-name
   git push heroku main
   ```

#### AWS
1. Use Elastic Beanstalk for easy deployment
2. Or deploy separately to EC2 instances

#### Docker (Coming Soon)
A Docker configuration will be available in future releases for easier deployment.

## 🔄 Updates

To update to the latest version:

```bash
git pull origin main
cd backend
npm install
cd ../frontend
npm install
```

Then restart both servers.

## 🆘 Support

For issues not covered in this guide:

1. Check the GitHub Issues page
2. Contact the development team
3. Refer to the documentation in the `docs` folder