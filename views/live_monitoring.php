<?php
// Only logged-in users can access this page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<div class="bg-white p-6 rounded-xl shadow-lg">
    <h2 class="text-2xl font-bold text-green-800 mb-6">Live Sound Monitoring</h2>
    <p class="text-gray-600 mb-6">Real-time monitoring of sound events detected by the system.</p>
    
    <!-- Event Counters -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-red-100 border-l-4 border-red-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-red-700">High Risk</p>
                    <p class="text-2xl font-bold text-red-800" id="high-risk-count">0</p>
                </div>
                <i class="fas fa-exclamation-triangle text-red-500 text-2xl"></i>
            </div>
        </div>
        
        <div class="bg-yellow-100 border-l-4 border-yellow-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-yellow-700">Medium Risk</p>
                    <p class="text-2xl font-bold text-yellow-800" id="medium-risk-count">0</p>
                </div>
                <i class="fas fa-exclamation-circle text-yellow-500 text-2xl"></i>
            </div>
        </div>
        
        <div class="bg-blue-100 border-l-4 border-blue-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-blue-700">Wildlife Alert</p>
                    <p class="text-2xl font-bold text-blue-800" id="wildlife-alert-count">0</p>
                </div>
                <i class="fas fa-dove text-blue-500 text-2xl"></i>
            </div>
        </div>
        
        <div class="bg-green-100 border-l-4 border-green-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-green-700">Normal</p>
                    <p class="text-2xl font-bold text-green-800" id="normal-count">0</p>
                </div>
                <i class="fas fa-check-circle text-green-500 text-2xl"></i>
            </div>
        </div>
    </div>
    
    <!-- Last Update Time -->
    <div class="mb-4 text-right text-sm text-gray-500">
        Last updated: <span id="last-update"><?php echo date('H:i:s'); ?></span>
    </div>
    
    <!-- Sound Events Table -->
    <div class="bg-gray-50 rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Timestamp</th>
                        <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Sound Type</th>
                        <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Confidence</th>
                        <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Location</th>
                        <th class="py-3 px-4 text-left text-sm font-semibold text-gray-700">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="py-2 px-4 border-b" colspan="5">Loading sound events...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Function to fetch and display sound events
function fetchSoundEvents() {
    fetch('/Ecosound/api/sound_events.php')
        .then(response => {
            // Check if response is OK (status 200-299)
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.status + ' ' + response.statusText);
            }
            
            // Check content type
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new Error('Expected JSON response but got: ' + contentType);
            }
            
            return response.json();
        })
        .then(data => {
            // Check if data is an array
            if (!Array.isArray(data)) {
                throw new Error('Expected array data but got: ' + typeof data);
            }
            
            const tbody = document.querySelector('tbody');
            
            // Clear existing rows except the loading row
            if (data.length > 0) {
                tbody.innerHTML = '';
                
                // Add new rows
                data.forEach(event => {
                    const row = document.createElement('tr');
                    
                    // Format timestamp
                    const timestamp = new Date(event.timestamp).toLocaleString();
                    
                    // Determine status badge based on sound type
                    let statusBadge = '';
                    if (['Chainsaw', 'Explosion', 'Gunshot'].includes(event.sound_type)) {
                        statusBadge = '<span class="bg-red-100 text-red-800 py-1 px-2 rounded">High Risk</span>';
                    } else if (['Heavy Machinery'].includes(event.sound_type)) {
                        statusBadge = '<span class="bg-yellow-100 text-yellow-800 py-1 px-2 rounded">Medium Risk</span>';
                    } else if (['Abnormal Bird Call'].includes(event.sound_type)) {
                        statusBadge = '<span class="bg-blue-100 text-blue-800 py-1 px-2 rounded">Wildlife Alert</span>';
                    } else {
                        statusBadge = '<span class="bg-green-100 text-green-800 py-1 px-2 rounded">Normal</span>';
                    }
                    
                    row.innerHTML = `
                        <td class="py-2 px-4 border-b">${timestamp}</td>
                        <td class="py-2 px-4 border-b">${event.sound_type || 'Unknown'}</td>
                        <td class="py-2 px-4 border-b">${event.confidence ? (event.confidence * 100).toFixed(1) + '%' : 'N/A'}</td>
                        <td class="py-2 px-4 border-b">${event.location || event.sensor_location || 'Unknown'}</td>
                        <td class="py-2 px-4 border-b">${statusBadge}</td>
                    `;
                    
                    tbody.appendChild(row);
                });
            } else {
                // Show message if no data
                tbody.innerHTML = '<tr><td class="py-2 px-4 border-b" colspan="5">No sound events detected yet</td></tr>';
            }
            
            // Update last update time
            const now = new Date();
            const lastUpdateElement = document.getElementById('last-update');
            if (lastUpdateElement) {
                lastUpdateElement.textContent = now.toLocaleTimeString();
            }
        })
        .catch(error => {
            console.error('Error fetching sound events:', error);
            const tbody = document.querySelector('tbody');
            if (tbody) {
                tbody.innerHTML = `<tr><td class="py-2 px-4 border-b text-red-600" colspan="5">Error loading data: ${error.message}</td></tr>`;
            }
        });
}

// Function to fetch and update event counters
function fetchEventCounts() {
    fetch('/Ecosound/api/event_counts.php')
        .then(response => {
            // Check if response is OK (status 200-299)
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.status + ' ' + response.statusText);
            }
            
            // Check content type
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new Error('Expected JSON response but got: ' + contentType);
            }
            
            return response.json();
        })
        .then(data => {
            // Check if data is an object
            if (typeof data !== 'object' || data === null) {
                throw new Error('Expected object data but got: ' + typeof data);
            }
            
            // Update counter elements only if they exist
            const highRiskElement = document.getElementById('high-risk-count');
            if (highRiskElement) {
                highRiskElement.textContent = data.high_risk || 0;
            }
            
            const mediumRiskElement = document.getElementById('medium-risk-count');
            if (mediumRiskElement) {
                mediumRiskElement.textContent = data.medium_risk || 0;
            }
            
            const wildlifeAlertElement = document.getElementById('wildlife-alert-count');
            if (wildlifeAlertElement) {
                wildlifeAlertElement.textContent = data.wildlife_alert || 0;
            }
            
            const normalElement = document.getElementById('normal-count');
            if (normalElement) {
                normalElement.textContent = data.normal || 0;
            }
        })
        .catch(error => {
            console.error('Error fetching event counts:', error);
            // Display error in the counters if they exist
            const highRiskElement = document.getElementById('high-risk-count');
            if (highRiskElement) {
                highRiskElement.textContent = 'Error';
            }
            
            const mediumRiskElement = document.getElementById('medium-risk-count');
            if (mediumRiskElement) {
                mediumRiskElement.textContent = 'Error';
            }
            
            const wildlifeAlertElement = document.getElementById('wildlife-alert-count');
            if (wildlifeAlertElement) {
                wildlifeAlertElement.textContent = 'Error';
            }
            
            const normalElement = document.getElementById('normal-count');
            if (normalElement) {
                normalElement.textContent = 'Error';
            }
        });
}

// Wait for DOM to be fully loaded before initializing
document.addEventListener('DOMContentLoaded', function() {
    // Fetch sound events and counters immediately when page loads
    fetchSoundEvents();
    fetchEventCounts();
    
    // Fetch sound events and counters every 5 seconds
    setInterval(fetchSoundEvents, 5000);
    setInterval(fetchEventCounts, 5000);
});
</script>