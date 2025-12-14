# EcoSound AI Monitor - Maintenance Guide

## Tailwind CSS Maintenance

### Updating Tailwind CSS

To update Tailwind CSS to the latest version:

```bash
npm update tailwindcss
```

### Rebuilding CSS

After making changes to `assets/css/input.css` or adding new Tailwind classes to HTML/PHP files:

```bash
npm run build-css
```

Or on Windows:
```cmd
build-css.bat
```

### Development Workflow

During development, run the watch script to automatically rebuild CSS when files change:

```bash
npm run watch-css
```

Or on Windows:
```cmd
watch-css.bat
```

### Troubleshooting

If styles are not appearing:
1. Ensure the HTML/PHP file is included in `tailwind.config.js` content paths
2. Run the build process to regenerate the CSS
3. Check browser developer tools for any CSS loading errors

## Database Maintenance

### Initializing the Database

To set up the database for the first time:

```bash
php init_db.php
```

### Populating Sample Data

To add sample data for testing:

```bash
php populate_sample_data.php
```

### Database Backup

To backup the database (requires mysqldump):

```bash
mysqldump -u [username] -p ecosound > ecosound_backup.sql
```

## API Maintenance

### Testing API Endpoints

To test if API endpoints are working:

```bash
curl http://localhost/ecosound/api/health.php
```

### Adding New API Endpoints

1. Create a new PHP file in the `api/` directory
2. Include `../config.php` for database access
3. Set appropriate headers:
   ```php
   header('Content-Type: application/json');
   header('Access-Control-Allow-Origin: *');
   ```
4. Implement the API logic
5. Test the endpoint

## AI Model Maintenance

### Installing Python Dependencies

To install dependencies for the AI components:

```bash
pip install -r ai_model/requirements.txt
```

For real-time processing components:
```bash
pip install -r ai_model/realtime_requirements.txt
```

### Running the AI Model

To test the sound classification model:

```bash
python ai_model/sound_classifier.py [audio_file_path]
```

### Running the WebSocket Server

To start the real-time WebSocket server:

```bash
python ai_model/websocket_server.py
```

## Security Maintenance

### Updating Dependencies

Regularly update PHP and Python dependencies to their latest secure versions.

### Password Security

User passwords are hashed using PHP's `password_hash()` function with the default bcrypt algorithm. No additional maintenance is required.

### Session Security

Sessions are managed by PHP's built-in session handling. Ensure your PHP installation is up to date.

## Performance Maintenance

### Clearing Logs

Periodically clear old log files:
```bash
# Remove log files older than 30 days
find . -name "*.log" -mtime +30 -delete
```

### Optimizing Database

Run database optimization periodically:
```sql
OPTIMIZE TABLE users, sound_events, sensors, alerts;
```

## Backup and Recovery

### Full Backup Script

Create a script to backup all project files and database:

```bash
#!/bin/bash
# Backup files
tar -czf ecosound_files_$(date +%Y%m%d).tar.gz --exclude='node_modules' --exclude='*.log' .

# Backup database
mysqldump -u [username] -p ecosound > ecosound_db_$(date +%Y%m%d).sql
```

### Recovery Process

1. Restore files from tar.gz backup
2. Restore database from SQL dump
3. Reinstall dependencies:
   ```bash
   npm install
   pip install -r ai_model/requirements.txt
   ```

## Monitoring

### Checking System Health

Visit the health check endpoint:
```
http://localhost/ecosound/api/health.php
```

### Log Monitoring

Check PHP error logs:
```bash
tail -f /var/log/apache2/error.log
```

Check application logs (if any):
```bash
tail -f logs/app.log
```

## Updating Documentation

When adding new features:
1. Update relevant documentation files
2. Add entries to this maintenance guide
3. Update README.md with new features
4. Update code comments where necessary