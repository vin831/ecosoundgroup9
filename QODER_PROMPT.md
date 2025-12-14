# Qoder Prompt for EcoSound AI Monitor Development

## System Overview
You are working on the EcoSound AI Monitor, an advanced environmental sound detection system designed to accurately identify specific sounds like chainsaw, truck engines, gunshots, and explosions in real-time with minimal false positives.

## Current Implementation Status
The system has been enhanced with the following features:
1. Accurate sound detection approach with audio preprocessing, CNN model, real-time sliding window detection, and confidence threshold
2. Enhanced chainsaw detection with Mel Spectrogram conversion and multi-class classifier
3. Dual verification system for false alarm prevention
4. Updated database schema with enhanced detection features
5. Improved dashboard with real-time monitoring features
6. Responsive sidebar UI implementation

## Available Files and Directories
- `ai_model/` - Contains the Python AI detection engine
- `api/` - PHP API endpoints for frontend-backend communication
- `assets/` - CSS, JavaScript, and other frontend assets
- `includes/` - Header and footer template files
- `views/` - Individual page views and components
- Root files - Main application pages and configuration

## Technologies in Use
- **Frontend**: HTML, CSS/TailwindCSS, JavaScript, Chart.js
- **Backend**: PHP 8.0+, MySQL 8.0+
- **AI Engine**: Python 3.8+, TensorFlow/Librosa
- **Web Server**: Apache/NGINX

## Development Guidelines
1. Follow existing code style and conventions
2. Maintain responsive design principles
3. Ensure cross-browser compatibility
4. Implement proper error handling
5. Write secure code with input validation
6. Optimize for performance
7. Maintain accessibility standards

## Next Development Steps
Consider implementing the following enhancements:
1. Real-time WebSocket integration for instant updates
2. Advanced analytics dashboard with trend visualization
3. Mobile app companion for field rangers
4. Integration with GPS tracking systems
5. Multi-language support for international deployments
6. Automated model retraining pipeline
7. Enhanced reporting and export features
8. Integration with emergency response systems

## Working with the Codebase
When making changes:
1. Always back up files before modification
2. Test changes in a development environment
3. Validate database schema changes
4. Ensure AI model compatibility
5. Check cross-component integration
6. Update documentation as needed

## Common Tasks
To assist with typical development activities:

### Adding New Sound Classes
1. Update SOUND_CLASSES in `ai_model/chainsaw_detector.py`
2. Retrain the AI model with new audio samples
3. Update frontend displays to handle new classifications
4. Modify database schema if needed for new metadata

### Creating New Dashboard Views
1. Create new files in `views/` directory
2. Add navigation links in `dashboard.php`
3. Implement required JavaScript functionality
4. Style with TailwindCSS classes
5. Connect to appropriate API endpoints

### Extending API Functionality
1. Create new files in `api/` directory
2. Follow existing patterns for database interaction
3. Implement proper error handling and validation
4. Return JSON responses with consistent structure
5. Update documentation for new endpoints

## System Architecture Reference
Refer to the following documents for detailed system information:
- `SYSTEM_ARCHITECTURE.md` - Complete system design
- `DATABASE_ERD.md` - Database structure and relationships
- `USER_FLOW.md` - User interaction workflows
- `DEPLOYMENT_GUIDE.md` - Installation and configuration

## Getting Started
To begin development:
1. Review the existing codebase structure
2. Understand the data flow between components
3. Identify areas for improvement or extension
4. Implement changes incrementally with testing
5. Document significant modifications

Ask for specific files or code sections when you need detailed information about implementation approaches or existing functionality.