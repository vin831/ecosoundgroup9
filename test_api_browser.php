<!DOCTYPE html>
<html>
<head>
    <title>API Test</title>
</head>
<body>
    <h1>API Test Page</h1>
    
    <h2>Sound Events API</h2>
    <button onclick="testSoundEvents()">Test Sound Events</button>
    <div id="soundEventsResult"></div>
    
    <h2>Event Counts API</h2>
    <button onclick="testEventCounts()">Test Event Counts</button>
    <div id="eventCountsResult"></div>

    <script>
        function testSoundEvents() {
            fetch('/Ecosound/api/sound_events.php')
                .then(response => {
                    document.getElementById('soundEventsResult').innerHTML = 
                        '<p>Status: ' + response.status + ' ' + response.statusText + '</p>' +
                        '<p>Content-Type: ' + response.headers.get('content-type') + '</p>';
                    
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    
                    return response.text();
                })
                .then(text => {
                    document.getElementById('soundEventsResult').innerHTML += 
                        '<p>Response:</p><pre>' + JSON.stringify(JSON.parse(text), null, 2) + '</pre>';
                })
                .catch(error => {
                    document.getElementById('soundEventsResult').innerHTML += 
                        '<p style="color: red;">Error: ' + error.message + '</p>';
                });
        }
        
        function testEventCounts() {
            fetch('/Ecosound/api/event_counts.php')
                .then(response => {
                    document.getElementById('eventCountsResult').innerHTML = 
                        '<p>Status: ' + response.status + ' ' + response.statusText + '</p>' +
                        '<p>Content-Type: ' + response.headers.get('content-type') + '</p>';
                    
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    
                    return response.text();
                })
                .then(text => {
                    document.getElementById('eventCountsResult').innerHTML += 
                        '<p>Response:</p><pre>' + JSON.stringify(JSON.parse(text), null, 2) + '</pre>';
                })
                .catch(error => {
                    document.getElementById('eventCountsResult').innerHTML += 
                        '<p style="color: red;">Error: ' + error.message + '</p>';
                });
        }
    </script>
</body>
</html>