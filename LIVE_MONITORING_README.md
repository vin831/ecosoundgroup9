# EcoSound AI Monitor - Live Monitoring Fix

## Issue Identified

The Live Monitoring feature was not displaying real-time data because:

1. The JavaScript was only updating the timestamp but not fetching actual sound events from the database
2. There were no sample data in the database to display
3. The counters for High Risk, Suspicious, and Normal events were static

## Fixes Implemented

### 1. Updated JavaScript Functionality

Modified `views/live_monitoring.php` to include:

- A function `fetchSoundEvents()` that calls the API endpoint to retrieve sound events
- A function `fetchEventCounts()` that retrieves the counts for different event types
- Both functions are called immediately on page load and then every 5 seconds

### 2. Created API Endpoints

Added two new API endpoints:

1. `api/sound_events.php` - Returns the latest 10 sound events with sensor information
2. `api/event_counts.php` - Returns counts for High Risk, Suspicious, and Normal events

### 3. Added Dynamic Elements

Updated the HTML to include IDs for the counter elements:
- `high-risk-count`
- `suspicious-count`
- `normal-count`

## How It Works Now

1. When the Live Monitoring page loads, it immediately fetches:
   - The latest sound events from the database
   - The current counts for each event category

2. Every 5 seconds, the page automatically updates:
   - The sound events table with the latest detections
   - The counters for High Risk, Suspicious, and Normal events
   - The "Last updated" timestamp

3. The system properly categorizes events:
   - **High Risk**: Chainsaw, Explosion, Gunshot
   - **Suspicious**: Truck, Axe Chopping
   - **Normal**: Birds, Wind, Insects

## Testing the Fix

To verify the fix is working:

1. Make sure your database has sound events (you can use the sample data script if needed)
2. Log in to the system and navigate to the Dashboard > Live Monitoring
3. You should see:
   - Actual sound events in the table
   - Updated counters for each event category
   - The "Last updated" timestamp changing every 5 seconds

## API Endpoints

You can also test the APIs directly:

- `http://localhost/ecosound/api/sound_events.php` - Returns JSON with latest events
- `http://localhost/ecosound/api/event_counts.php` - Returns JSON with event counts

Both endpoints are CORS-enabled for cross-origin requests.