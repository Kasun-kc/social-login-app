# Google OAuth Integration Setup Guide

This guide will help you set up Google OAuth authentication and integrate Google APIs (Calendar, Gmail, Tasks) into your Laravel application.

## Prerequisites

- Laravel 12 project (already set up)
- Google Cloud Console account
- Composer and PHP installed

## Step 1: Set up Google Cloud Console

### 1.1 Create a Google Cloud Project

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select an existing one
3. Enable the following APIs:
   - Google+ API
   - Google Calendar API
   - Gmail API
   - Google Tasks API

### 1.2 Create OAuth 2.0 Credentials

1. Go to "APIs & Services" > "Credentials"
2. Click "Create Credentials" > "OAuth 2.0 Client IDs"
3. Choose "Web application" as the application type
4. Add authorized redirect URIs:
   - `http://localhost:8000/auth/google/callback` (for local development)
   - `https://yourdomain.com/auth/google/callback` (for production)
5. Note down your Client ID and Client Secret

## Step 2: Configure Environment Variables

Add the following to your `.env` file:

```env
# Google OAuth Configuration
GOOGLE_CLIENT_ID=your_google_client_id_here
GOOGLE_CLIENT_SECRET=your_google_client_secret_here
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback

# Database Configuration (if not already set)
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

## Step 3: Run Database Migrations

Since we're having terminal issues, you can run this manually:

```bash
php artisan migrate:fresh
```

Or if you're using Laragon, you can:
1. Open Laragon
2. Right-click on the Laragon tray icon
3. Select "Terminal"
4. Navigate to your project directory
5. Run: `php artisan migrate:fresh`

## Step 4: Generate Application Key

```bash
php artisan key:generate
```

## Step 5: Test the Application

1. Start your Laravel development server:
   ```bash
   php artisan serve
   ```

2. Visit `http://localhost:8000` in your browser

3. Click "Login with Google" to test the OAuth flow

## Required Google API Scopes

The application requests the following scopes:

- `https://www.googleapis.com/auth/userinfo.email` - Access to user's email
- `https://www.googleapis.com/auth/userinfo.profile` - Access to user's profile
- `https://www.googleapis.com/auth/calendar.readonly` - Read access to Google Calendar
- `https://www.googleapis.com/auth/gmail.readonly` - Read access to Gmail
- `https://www.googleapis.com/auth/tasks.readonly` - Read access to Google Tasks

## Features Implemented

### 1. Google OAuth Authentication
- Secure login with Google account
- Automatic user creation/update
- Token storage and refresh handling

### 2. Google Calendar Integration
- View upcoming calendar events
- Display event details (title, time, location, description)
- Show attendee count

### 3. Gmail Integration
- View latest inbox messages
- Display sender, subject, date, and message snippet
- Responsive email preview

### 4. Google Tasks Integration
- View all task lists and tasks
- Display task status (completed/pending)
- Show due dates with overdue indicators
- Task notes and list categorization

## File Structure

```
app/
├── Http/Controllers/
│   ├── GoogleController.php      # Google OAuth and API handling
│   └── DashboardController.php   # Dashboard functionality
├── Models/
│   └── User.php                  # User model with Google fields
resources/views/
├── layouts/
│   └── app.blade.php            # Main layout template
├── google/
│   ├── calendar.blade.php       # Calendar events view
│   ├── gmail.blade.php          # Gmail messages view
│   └── tasks.blade.php          # Google Tasks view
├── dashboard.blade.php          # Dashboard view
└── welcome.blade.php            # Welcome/login page
routes/
└── web.php                      # Application routes
config/
└── services.php                 # Google OAuth configuration
```

## Troubleshooting

### Common Issues:

1. **"Invalid redirect URI" error**
   - Ensure the redirect URI in Google Cloud Console matches exactly
   - Check for trailing slashes or protocol mismatches

2. **"Access token expired" error**
   - The application automatically handles token refresh
   - If issues persist, try logging out and back in

3. **"API not enabled" error**
   - Make sure all required Google APIs are enabled in Cloud Console
   - Check API quotas and billing status

4. **Database migration errors**
   - Ensure SQLite is properly configured
   - Check file permissions for database directory

### Debug Mode

To enable debug mode, set in `.env`:
```env
APP_DEBUG=true
APP_ENV=local
```

## Security Considerations

1. **Environment Variables**: Never commit `.env` file to version control
2. **Token Storage**: Access tokens are encrypted in the database
3. **Scope Limitation**: Only read-only scopes are requested
4. **HTTPS**: Use HTTPS in production for secure OAuth flow

## Production Deployment

1. Update redirect URIs in Google Cloud Console
2. Set `APP_ENV=production` in `.env`
3. Configure proper database (MySQL/PostgreSQL)
4. Set up SSL certificate for HTTPS
5. Update `GOOGLE_REDIRECT_URI` to production URL

## API Rate Limits

Be aware of Google API rate limits:
- Calendar API: 1,000,000 queries per day
- Gmail API: 1,000,000 queries per day
- Tasks API: 1,000,000 queries per day

Monitor usage in Google Cloud Console to avoid hitting limits. 