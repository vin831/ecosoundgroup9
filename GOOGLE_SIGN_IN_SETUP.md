# Google Sign-In Setup Guide

## Prerequisites
1. A Google Account
2. Access to the Google Cloud Console

## Steps to Configure Google Sign-In

### 1. Create a Google Cloud Project
1. Go to the [Google Cloud Console](https://console.cloud.google.com/)
2. Click "Select a project" then "New Project"
3. Enter a project name (e.g., "EcoSound Monitor")
4. Click "Create"

### 2. Enable the Google+ API
1. In the Google Cloud Console, with your project selected
2. Navigate to "APIs & Services" > "Library"
3. Search for "Google+ API"
4. Click on "Google+ API" and then click "Enable"

### 3. Configure OAuth Consent Screen
1. In the Google Cloud Console, go to "APIs & Services" > "OAuth consent screen"
2. Select "External" and click "Create"
3. Fill in the required fields:
   - App name: EcoSound Monitor
   - User support email: Your email
   - Developer contact information: Your email
4. Click "Save and Continue"
5. On the Scopes page, click "Save and Continue"
6. On the Test users page, add your email address
7. Click "Save and Continue" then "Back to Dashboard"

### 4. Create OAuth 2.0 Credentials
1. In the Google Cloud Console, go to "APIs & Services" > "Credentials"
2. Click "Create Credentials" > "OAuth client ID"
3. Application type: Web application
4. Name: EcoSound Monitor
5. Authorized JavaScript origins:
   - http://localhost
   - http://localhost:8000
   - http://127.0.0.1
6. Authorized redirect URIs:
   - http://localhost/Ecosound/api/google_callback.php
   - http://127.0.0.1/Ecosound/api/google_callback.php
7. Click "Create"
8. Copy the Client ID and Client Secret

### 5. Update Configuration Files
1. Open `config_google.php` in your project
2. Replace `YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com` with your actual Client ID
3. Replace `YOUR_GOOGLE_CLIENT_SECRET` with your actual Client Secret

### 6. Install Dependencies
1. Open a terminal in your project directory
2. Run: `composer install`

## Troubleshooting
- If you get a "403 Forbidden" error, check that your Client ID is correct
- Make sure the redirect URI in Google Cloud Console matches exactly with your configuration
- Ensure the Google+ API is enabled for your project

## Security Notes
- Never commit your actual Client ID or Client Secret to version control
- Consider using environment variables for sensitive configuration