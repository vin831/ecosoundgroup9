# Development Setup Guide

## 🛠️ Prerequisites

Before setting up the development environment, ensure you have the following installed:

1. **Node.js** (v16 or higher)
   - Download from [nodejs.org](https://nodejs.org/)
   - Verify with: `node --version` and `npm --version`

2. **MongoDB** (v4.4 or higher)
   - Download from [mongodb.com](https://www.mongodb.com/try/download/community)
   - Or use MongoDB Atlas for cloud hosting

3. **Git**
   - Download from [git-scm.com](https://git-scm.com/)
   - Verify with: `git --version`

4. **Code Editor**
   - Recommended: Visual Studio Code with extensions:
     - ES Lint
     - Prettier
     - GitLens
     - Bracket Pair Colorizer

## 📁 Project Structure

```
EcoSound-AI-Monitor/
├── backend/                 # Backend API and WebSocket server
│   ├── controllers/         # Request handlers
│   ├── models/              # Database models
│   ├── routes/              # API routes
│   ├── services/            # Business logic services
│   ├── middleware/          # Custom middleware
│   ├── utils/               # Utility functions
│   ├── config/              # Configuration files
│   ├── package.json         # Backend dependencies
│   └── server.js            # Main server file
├── frontend/                # React frontend application
│   ├── src/                 # Source code
│   │   ├── components/      # React components
│   │   ├── assets/          # Images, icons, etc.
│   │   ├── utils/           # Frontend utilities
│   │   ├── services/        # API service clients
│   │   ├── contexts/        # React contexts
│   │   ├── pages/           # Page components
│   │   ├── App.jsx          # Main App component
│   │   └── main.jsx         # Entry point
│   ├── public/              # Static assets
│   ├── package.json         # Frontend dependencies
│   └── vite.config.js       # Vite configuration
├── ai-model/                # AI/ML model files
│   ├── data/                # Training data
│   └── model.js             # TensorFlow.js model
├── docs/                    # Documentation
│   ├── README.md            # Main documentation
│   ├── API.md               # API documentation
│   ├── ARCHITECTURE.md      # System architecture
│   ├── INSTALLATION.md      # Installation guide
│   ├── USER_GUIDE.md        # User manual
│   ├── MODEL_TRAINING.md    # Model training guide
│   └── DEVELOPMENT_SETUP.md # This file
├── package.json             # Root package.json
└── .gitignore              # Git ignore file
```

## 🚀 Initial Setup

### 1. Clone the Repository

```bash
git clone https://github.com/yourusername/ecosound-ai-monitor.git
cd ecosound-ai-monitor
```

### 2. Install Root Dependencies

```bash
npm install
```

### 3. Backend Setup

Navigate to the backend directory:
```bash
cd backend
```

Install backend dependencies:
```bash
npm install
```

Create a `.env` file with the following content:
```env
# MongoDB Configuration
MONGODB_URI=mongodb://localhost:27017/ecosound

# Twilio Configuration (optional for development)
# TWILIO_ACCOUNT_SID=your_account_sid
# TWILIO_AUTH_TOKEN=your_auth_token
# TWILIO_PHONE_NUMBER=your_twilio_number

# Server Configuration
PORT=5000
JWT_SECRET=your_jwt_secret_here_for_development_only
```

### 4. Frontend Setup

Navigate to the frontend directory:
```bash
cd ../frontend
```

Install frontend dependencies:
```bash
npm install
```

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

## 🧪 Testing

### Backend Testing

Run backend tests:
```bash
cd backend
npm test
```

### Frontend Testing

Run frontend tests:
```bash
cd frontend
npm test
```

### End-to-End Testing

Run E2E tests:
```bash
npm run test:e2e
```

## 📦 Dependencies

### Backend Dependencies

| Package | Version | Purpose |
|---------|---------|---------|
| express | ^4.18.2 | Web framework |
| socket.io | ^4.6.0 | WebSocket server |
| mongoose | ^6.9.0 | MongoDB ODM |
| twilio | ^4.8.0 | SMS/Voice API |
| dotenv | ^16.0.3 | Environment variables |
| cors | ^2.8.5 | CORS middleware |

### Frontend Dependencies

| Package | Version | Purpose |
|---------|---------|---------|
| react | ^18.2.0 | UI library |
| react-dom | ^18.2.0 | React DOM renderer |
| react-router-dom | ^6.8.0 | Routing |
| tailwindcss | ^3.2.4 | Styling framework |
| axios | ^1.3.0 | HTTP client |
| leaflet | ^1.9.3 | Mapping |
| tensorflow | ^4.10.0 | Machine learning |

## 🛠️ Development Tools

### Code Quality

1. **ESLint**: Code linting
   ```bash
   npm run lint
   ```

2. **Prettier**: Code formatting
   ```bash
   npm run format
   ```

### Debugging

1. **Node.js Inspector**
   ```bash
   npm run debug
   ```

2. **Browser DevTools**
   - Open with F12 in most browsers
   - React DevTools extension recommended

### Profiling

1. **Backend Profiling**
   ```bash
   npm run profile
   ```

2. **Frontend Profiling**
   - Use React DevTools Profiler
   - Chrome Performance tab

## 🌿 Git Workflow

### Branching Strategy

1. **Main Branch**: Production-ready code
2. **Development Branch**: Integration branch for features
3. **Feature Branches**: Individual feature development

### Creating a Feature Branch

```bash
git checkout development
git pull origin development
git checkout -b feature/your-feature-name
```

### Commit Guidelines

Follow conventional commits:
- `feat:` New feature
- `fix:` Bug fix
- `docs:` Documentation changes
- `style:` Code style changes
- `refactor:` Code refactoring
- `test:` Adding tests
- `chore:` Maintenance tasks

Example:
```bash
git commit -m "feat: add real-time audio visualization"
```

### Pull Requests

1. Push your branch:
   ```bash
   git push origin feature/your-feature-name
   ```

2. Create PR on GitHub
3. Request review from team members
4. Address feedback
5. Merge after approval

## 🐛 Debugging Guide

### Common Issues

#### 1. Port Already in Use
```bash
# Kill process on port 5000
lsof -i :5000
kill -9 <PID>

# Or change port in .env
PORT=5001
```

#### 2. MongoDB Connection Failed
```bash
# Check if MongoDB is running
mongod --version

# Start MongoDB service
sudo systemctl start mongod  # Linux
brew services start mongodb-community  # macOS
```

#### 3. Node Modules Issues
```bash
# Clean install
rm -rf node_modules package-lock.json
npm install
```

#### 4. Environment Variables
```bash
# Check if .env file exists
cat .env

# Verify variables are loaded
console.log(process.env.YOUR_VARIABLE);
```

### Logging

#### Backend Logging
```javascript
// Info level
console.log('Information message');

// Warning level
console.warn('Warning message');

// Error level
console.error('Error message');
```

#### Frontend Logging
```javascript
// Info level
console.log('Information message');

// Debug level
console.debug('Debug message');

// Error level
console.error('Error message');
```

## 📈 Performance Monitoring

### Backend Metrics

1. **Response Times**
   - Monitor API response times
   - Set up alerts for slow responses

2. **Memory Usage**
   - Track Node.js heap usage
   - Monitor for memory leaks

3. **CPU Usage**
   - Monitor server CPU consumption
   - Optimize intensive operations

### Frontend Metrics

1. **Bundle Size**
   ```bash
   npm run analyze
   ```

2. **Render Performance**
   - Use React DevTools Profiler
   - Minimize re-renders

3. **Network Requests**
   - Monitor API call frequency
   - Optimize data fetching

## 🔒 Security Development

### Authentication

1. **JWT Handling**
   - Never store JWT in localStorage for production
   - Use HttpOnly cookies when possible

2. **Password Security**
   - Always hash passwords
   - Use bcrypt or similar libraries

### Data Protection

1. **Input Validation**
   - Validate all user inputs
   - Sanitize data before database storage

2. **API Security**
   - Implement rate limiting
   - Use helmet.js for HTTP headers

### Environment Variables

1. **Secrets Management**
   - Never commit secrets to repository
   - Use .env files for development
   - Use secret management services for production

## 🔄 CI/CD Pipeline

### GitHub Actions

The project includes workflows for:

1. **Testing**
   - Runs on every push and pull request
   - Executes unit and integration tests

2. **Building**
   - Builds frontend and backend
   - Creates deployment artifacts

3. **Deployment**
   - Deploys to staging environment
   - Requires manual approval for production

### Local Testing

Before pushing changes:

```bash
# Run all tests
npm test

# Check code quality
npm run lint

# Build application
npm run build
```

## 📚 Documentation

### Updating Documentation

1. **API Documentation**
   - Update `docs/API.md` when adding/modifying endpoints
   - Include request/response examples

2. **User Guide**
   - Update `docs/USER_GUIDE.md` for user-facing changes
   - Include screenshots when helpful

3. **Architecture Docs**
   - Update `docs/ARCHITECTURE.md` for system changes
   - Include diagrams when applicable

### Code Comments

1. **Function Documentation**
   ```javascript
   /**
    * Processes audio data for threat detection
    * @param {Array} audioData - Audio samples
    * @returns {Object} Detection result
    */
   function processAudio(audioData) { }
   ```

2. **Complex Logic**
   - Add inline comments for complex algorithms
   - Explain business logic decisions

## 🎯 Development Best Practices

### Code Organization

1. **Separation of Concerns**
   - Keep business logic in services
   - Keep request handling in controllers
   - Keep data access in models

2. **Consistent Naming**
   - Use camelCase for variables/functions
   - Use PascalCase for components/classes
   - Use UPPER_SNAKE_CASE for constants

### Error Handling

1. **Try-Catch Blocks**
   ```javascript
   try {
     // Operation that might fail
   } catch (error) {
     // Handle error appropriately
     console.error('Operation failed:', error);
   }
   ```

2. **Graceful Degradation**
   - Handle missing services gracefully
   - Provide fallback functionality

### Performance Optimization

1. **Lazy Loading**
   - Load components only when needed
   - Code-split large bundles

2. **Caching**
   - Cache expensive operations
   - Use memoization for pure functions

3. **Database Queries**
   - Index frequently queried fields
   - Limit result sets
   - Use aggregation pipelines for complex queries

This development setup guide should help you get started with contributing to the EcoSound AI Monitor project. If you encounter any issues, please check the troubleshooting section or reach out to the development team.