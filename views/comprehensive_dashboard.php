<div class="bg-white p-6 rounded-xl shadow-lg">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-green-800">Comprehensive Environmental Monitoring Dashboard</h2>
            <p class="text-gray-600">Real-time overview of all environmental sound detections and system status</p>
        </div>
        <div class="flex space-x-2">
            <button id="refreshDashboard" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-sync mr-1"></i>Refresh
            </button>
            <button id="exportData" class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-download mr-1"></i>Export
            </button>
        </div>
    </div>
    
    <!-- Key Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
        <div class="bg-red-100 border-l-4 border-red-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-red-700">High Priority Alerts</p>
                    <p class="text-2xl font-bold text-red-800" id="high-priority">0</p>
                </div>
                <i class="fas fa-exclamation-triangle text-red-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-yellow-100 border-l-4 border-yellow-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-yellow-700">Medium Priority</p>
                    <p class="text-2xl font-bold text-yellow-800" id="medium-priority">0</p>
                </div>
                <i class="fas fa-exclamation-circle text-yellow-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-green-100 border-l-4 border-green-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-green-700">Active Sensors</p>
                    <p class="text-2xl font-bold text-green-800" id="active-sensors">0</p>
                </div>
                <i class="fas fa-satellite text-green-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-blue-100 border-l-4 border-blue-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-blue-700">Active Assignments</p>
                    <p class="text-2xl font-bold text-blue-800" id="active-assignments">0</p>
                </div>
                <i class="fas fa-tasks text-blue-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-purple-100 border-l-4 border-purple-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-purple-700">Total Detections</p>
                    <p class="text-2xl font-bold text-purple-800" id="total-detections">0</p>
                </div>
                <i class="fas fa-bell text-purple-500 text-3xl"></i>
            </div>
        </div>
    </div>
    
    <!-- Recent Detections Map -->
    <div class="mb-8">
        <h3 class="text-xl font-bold mb-4">Recent Detections Map</h3>
        <div id="detectionMap" class="bg-gray-100 rounded-lg h-96 relative">
            <div id="mapContainer" style="height: 100%; width: 100%;"></div>
            <div id="mapLoading" class="absolute inset-0 flex items-center justify-center bg-gray-200 bg-opacity-75">
                <p class="text-gray-700">Loading map...</p>
            </div>
        </div>
    </div>
    
    <!-- Recent High Priority Alerts -->
    <div class="mb-8">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">Recent High Priority Alerts</h3>
            <a href="dashboard.php?tab=sound_logs" class="text-green-600 hover:text-green-800">
                View All Alerts <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="py-2 px-4 border-b text-left">Time</th>
                        <th class="py-2 px-4 border-b text-left">Sound Type</th>
                        <th class="py-2 px-4 border-b text-left">Location</th>
                        <th class="py-2 px-4 border-b text-left">Confidence</th>
                        <th class="py-2 px-4 border-b text-left">Status</th>
                        <th class="py-2 px-4 border-b text-left">Actions</th>
                    </tr>
                </thead>
                <tbody id="highPriorityAlerts">
                    <tr>
                        <td colspan="6" class="py-4 px-4 border-b text-center text-gray-500">
                            Loading alerts...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- System Status -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Sensor Status -->
        <div class="bg-gray-50 p-6 rounded-lg">
            <h3 class="text-xl font-bold mb-4">Sensor Network Status</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="py-2 px-4 border-b text-left">Sensor</th>
                            <th class="py-2 px-4 border-b text-left">Battery</th>
                            <th class="py-2 px-4 border-b text-left">Status</th>
                            <th class="py-2 px-4 border-b text-left">Last Comm</th>
                        </tr>
                    </thead>
                    <tbody id="sensorStatus">
                        <tr>
                            <td colspan="4" class="py-4 px-4 border-b text-center text-gray-500">
                                Loading sensor status...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Patrol Assignments -->
        <div class="bg-gray-50 p-6 rounded-lg">
            <h3 class="text-xl font-bold mb-4">Active Patrol Assignments</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="py-2 px-4 border-b text-left">Incident</th>
                            <th class="py-2 px-4 border-b text-left">Officer</th>
                            <th class="py-2 px-4 border-b text-left">Assigned</th>
                            <th class="py-2 px-4 border-b text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody id="patrolAssignments">
                        <tr>
                            <td colspan="4" class="py-4 px-4 border-b text-center text-gray-500">
                                Loading assignments...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Detection Trends -->
    <div>
        <h3 class="text-xl font-bold mb-4">Detection Trends</h3>
        <div id="detectionTrends" class="bg-gray-100 rounded-lg h-64 flex items-center justify-center">
            <p class="text-gray-500">Chart visualization would appear here in a real implementation</p>
        </div>
    </div>
</div>

<script>
// Global variables
let soundEvents = [];
let sensors = [];
let assignments = [];

// DOM elements
const refreshDashboardBtn = document.getElementById('refreshDashboard');
const exportDataBtn = document.getElementById('exportData');
const highPriorityAlerts = document.getElementById('highPriorityAlerts');
const sensorStatus = document.getElementById('sensorStatus');
const patrolAssignments = document.getElementById('patrolAssignments');

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    loadDashboardData();
});

refreshDashboardBtn.addEventListener('click', loadDashboardData);
exportDataBtn.addEventListener('click', exportDashboardData);

// Load all dashboard data
function loadDashboardData() {
    loadSoundEvents();
    loadSensors();
    loadPatrolAssignments();
}

// Load sound events from API
function loadSoundEvents() {
    fetch('/Ecosound/api/sound_events.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.statusText);
            }
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new Error('Response is not JSON: ' + contentType);
            }
            return response.json();
        })
        .then(data => {
            soundEvents = data;
            updateHighPriorityAlerts();
            updateStats();
        })
        .catch(error => {
            console.error('Error loading sound events:', error);
            highPriorityAlerts.innerHTML = '<tr><td colspan="6" class="py-4 px-4 border-b text-center text-red-500">Error loading alerts</td></tr>';
        });
}

// Load sensors from API
function loadSensors() {
    fetch('/Ecosound/api/manage_sensors.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.statusText);
            }
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new Error('Response is not JSON: ' + contentType);
            }
            return response.json();
        })
        .then(data => {
            sensors = data;
            updateSensorStatus();
            updateStats();
        })
        .catch(error => {
            console.error('Error loading sensors:', error);
            sensorStatus.innerHTML = '<tr><td colspan="4" class="py-4 px-4 border-b text-center text-red-500">Error loading sensor status</td></tr>';
        });
}

// Load patrol assignments from API
function loadPatrolAssignments() {
    fetch('/Ecosound/api/manage_patrol.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.statusText);
            }
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new Error('Response is not JSON: ' + contentType);
            }
            return response.json();
        })
        .then(data => {
            assignments = data;
            updatePatrolAssignments();
            updateStats();
        })
        .catch(error => {
            console.error('Error loading assignments:', error);
            patrolAssignments.innerHTML = '<tr><td colspan="4" class="py-4 px-4 border-b text-center text-red-500">Error loading assignments</td></tr>';
        });
}

// Update high priority alerts table
function updateHighPriorityAlerts() {
    // Filter for high priority events (Chainsaw, Explosion, Gunshot)
    const highPriorityEvents = soundEvents.filter(event => 
        ['Chainsaw', 'Explosion', 'Gunshot'].includes(event.sound_type)
    ).slice(0, 5); // Limit to 5 most recent
    
    if (highPriorityEvents.length === 0) {
        highPriorityAlerts.innerHTML = '<tr><td colspan="6" class="py-4 px-4 border-b text-center text-gray-500">No high priority alerts</td></tr>';
        return;
    }
    
    highPriorityAlerts.innerHTML = '';
    
    highPriorityEvents.forEach(event => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="py-2 px-4 border-b">${new Date(event.timestamp).toLocaleString()}</td>
            <td class="py-2 px-4 border-b">${event.sound_type}</td>
            <td class="py-2 px-4 border-b">${event.location || 'Unknown'}</td>
            <td class="py-2 px-4 border-b">${(event.confidence * 100).toFixed(1)}%</td>
            <td class="py-2 px-4 border-b">
                <span class="px-2 py-1 rounded text-xs font-bold bg-red-100 text-red-800">
                    High Priority
                </span>
            </td>
            <td class="py-2 px-4 border-b">
                <button onclick="assignOfficer(${event.id})" class="bg-green-600 hover:bg-green-700 text-white text-xs py-1 px-2 rounded">
                    Assign Officer
                </button>
            </td>
        `;
        highPriorityAlerts.appendChild(row);
    });
}

// Update sensor status table
function updateSensorStatus() {
    if (sensors.length === 0) {
        sensorStatus.innerHTML = '<tr><td colspan="4" class="py-4 px-4 border-b text-center text-gray-500">No sensors found</td></tr>';
        return;
    }
    
    sensorStatus.innerHTML = '';
    
    // Show first 5 sensors
    sensors.slice(0, 5).forEach(sensor => {
        // Determine status color
        const statusColor = sensor.status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
        
        // Determine battery color
        let batteryColor = 'bg-green-100 text-green-800';
        if (sensor.battery_level < 30) {
            batteryColor = 'bg-red-100 text-red-800';
        } else if (sensor.battery_level < 60) {
            batteryColor = 'bg-yellow-100 text-yellow-800';
        }
        
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="py-2 px-4 border-b">${sensor.location_name}</td>
            <td class="py-2 px-4 border-b">
                <span class="px-2 py-1 rounded text-xs font-bold ${batteryColor}">
                    ${sensor.battery_level}%
                </span>
            </td>
            <td class="py-2 px-4 border-b">
                <span class="px-2 py-1 rounded text-xs font-bold ${statusColor}">
                    ${sensor.status.charAt(0).toUpperCase() + sensor.status.slice(1)}
                </span>
            </td>
            <td class="py-2 px-4 border-b">${sensor.last_communication ? new Date(sensor.last_communication).toLocaleTimeString() : 'Never'}</td>
        `;
        sensorStatus.appendChild(row);
    });
}

// Update patrol assignments table
function updatePatrolAssignments() {
    // Filter for active assignments
    const activeAssignments = assignments.filter(assignment => 
        assignment.status !== 'completed'
    ).slice(0, 5); // Limit to 5 most recent
    
    if (activeAssignments.length === 0) {
        patrolAssignments.innerHTML = '<tr><td colspan="4" class="py-4 px-4 border-b text-center text-gray-500">No active assignments</td></tr>';
        return;
    }
    
    patrolAssignments.innerHTML = '';
    
    activeAssignments.forEach(assignment => {
        // Determine status color
        let statusColor = 'bg-gray-100 text-gray-800';
        let statusText = 'Unknown';
        
        switch(assignment.status) {
            case 'assigned':
                statusColor = 'bg-yellow-100 text-yellow-800';
                statusText = 'Assigned';
                break;
            case 'in_progress':
                statusColor = 'bg-blue-100 text-blue-800';
                statusText = 'In Progress';
                break;
        }
        
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="py-2 px-4 border-b">${assignment.incident_details || 'Unknown Incident'}</td>
            <td class="py-2 px-4 border-b">${assignment.officer_name || 'Unassigned'}</td>
            <td class="py-2 px-4 border-b">${new Date(assignment.date_assigned).toLocaleDateString()}</td>
            <td class="py-2 px-4 border-b">
                <span class="px-2 py-1 rounded text-xs font-bold ${statusColor}">
                    ${statusText}
                </span>
            </td>
        `;
        patrolAssignments.appendChild(row);
    });
}

// Update statistics
function updateStats() {
    // Count high priority alerts
    const highPriorityCount = soundEvents.filter(event => 
        ['Chainsaw', 'Explosion', 'Gunshot'].includes(event.sound_type)
    ).length;
    document.getElementById('high-priority').textContent = highPriorityCount;
    
    // Count medium priority alerts
    const mediumPriorityCount = soundEvents.filter(event => 
        ['Truck', 'Axe Chopping'].includes(event.sound_type)
    ).length;
    document.getElementById('medium-priority').textContent = mediumPriorityCount;
    
    // Count active sensors
    const activeSensorsCount = sensors.filter(sensor => sensor.status === 'active').length;
    document.getElementById('active-sensors').textContent = activeSensorsCount;
    
    // Count active assignments
    const activeAssignmentsCount = assignments.filter(assignment => assignment.status !== 'completed').length;
    document.getElementById('active-assignments').textContent = activeAssignmentsCount;
    
    // Total detections
    document.getElementById('total-detections').textContent = soundEvents.length;
}

// Assign officer to incident
function assignOfficer(eventId) {
    // Redirect to patrol deployment page with event ID
    window.location.href = 'dashboard.php?tab=patrol&event=' + eventId;
}

// Export dashboard data
function exportDashboardData() {
    alert('Export functionality would be implemented here.');
}

// Add Leaflet CSS and JS dynamically
function loadLeaflet() {
    // Add Leaflet CSS
    const leafletCSS = document.createElement('link');
    leafletCSS.rel = 'stylesheet';
    leafletCSS.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
    document.head.appendChild(leafletCSS);
    
    // Add Leaflet JS
    const leafletJS = document.createElement('script');
    leafletJS.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
    leafletJS.onload = initializeMap;
    document.head.appendChild(leafletJS);
}

// Initialize the map
let detectionMap;
let markers = [];

function initializeMap() {
    // Hide loading indicator
    document.getElementById('mapLoading').style.display = 'none';
    
    // Initialize the map
    detectionMap = L.map('mapContainer').setView([13.7569, 121.0539], 10); // Centered on Philippines
    
    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(detectionMap);
    
    // Add sample markers for demonstration
    addSampleMarkers();
    
    // Load real sensor data
    loadSensorLocations();
}

// Add sample markers for demonstration
function addSampleMarkers() {
    const sampleLocations = [
        {lat: 13.7569, lng: 121.0539, type: 'Chainsaw', confidence: 0.92, time: '2023-06-15 14:30'},
        {lat: 13.8000, lng: 121.1000, type: 'Truck', confidence: 0.85, time: '2023-06-15 13:45'},
        {lat: 13.7000, lng: 121.0000, type: 'Gunshot', confidence: 0.95, time: '2023-06-15 12:15'}
    ];
    
    sampleLocations.forEach(location => {
        addDetectionMarker(location.lat, location.lng, location.type, location.confidence, location.time);
    });
}

// Add a detection marker to the map
function addDetectionMarker(lat, lng, type, confidence, time) {
    // Determine marker color based on sound type
    let markerColor;
    switch(type) {
        case 'Chainsaw':
            markerColor = 'red';
            break;
        case 'Truck':
            markerColor = 'orange';
            break;
        case 'Gunshot':
            markerColor = 'red';
            break;
        case 'Explosion':
            markerColor = 'red';
            break;
        default:
            markerColor = 'blue';
    }
    
    // Create custom icon
    const icon = L.divIcon({
        className: 'detection-marker',
        html: `<div class="marker-pin" style="background-color: ${markerColor};"></div>`,
        iconSize: [30, 42],
        iconAnchor: [15, 42]
    });
    
    // Create marker
    const marker = L.marker([lat, lng], {icon: icon}).addTo(detectionMap);
    
    // Add popup with information
    marker.bindPopup(`
        <div class="p-2">
            <h4 class="font-bold text-${markerColor}-600">${type} Detected</h4>
            <p class="text-sm">Confidence: ${(confidence * 100).toFixed(1)}%</p>
            <p class="text-sm">Time: ${time}</p>
            <p class="text-xs mt-1">Location: ${lat.toFixed(4)}, ${lng.toFixed(4)}</p>
        </div>
    `);
    
    markers.push(marker);
}

// Load real sensor locations from API
function loadSensorLocations() {
    fetch('/Ecosound/api/manage_sensors.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.statusText);
            }
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new Error('Response is not JSON: ' + contentType);
            }
            return response.json();
        })
        .then(data => {
            data.forEach(sensor => {
                if (sensor.latitude && sensor.longitude) {
                    // Add sensor marker
                    const icon = L.divIcon({
                        className: 'sensor-marker',
                        html: `<div class="sensor-pin" style="background-color: ${sensor.status === 'active' ? 'green' : 'gray'};"></div>`,
                        iconSize: [24, 32],
                        iconAnchor: [12, 32]
                    });
                    
                    const marker = L.marker([parseFloat(sensor.latitude), parseFloat(sensor.longitude)], {icon: icon}).addTo(detectionMap);
                    marker.bindPopup(`
                        <div class="p-2">
                            <h4 class="font-bold text-green-600">Sensor Device</h4>
                            <p class="text-sm">${sensor.location_name}</p>
                            <p class="text-xs">Battery: ${sensor.battery_level}%</p>
                            <p class="text-xs">Status: ${sensor.status}</p>
                            <p class="text-xs mt-1">Coords: ${parseFloat(sensor.latitude).toFixed(4)}, ${parseFloat(sensor.longitude).toFixed(4)}</p>
                        </div>
                    `);
                    markers.push(marker);
                }
            });
        })
        .catch(error => {
            console.error('Error loading sensor locations:', error);
        });
}

// Add CSS for custom markers
function addCustomMarkerStyles() {
    const style = document.createElement('style');
    style.textContent = `
        .marker-pin {
            width: 30px;
            height: 30px;
            border-radius: 50% 50% 50% 0;
            position: relative;
            transform: rotate(-45deg);
            box-shadow: 0 0 5px rgba(0,0,0,0.5);
        }
        
        .sensor-pin {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            position: relative;
            box-shadow: 0 0 5px rgba(0,0,0,0.5);
        }
        
        .detection-marker:hover .marker-pin,
        .sensor-marker:hover .sensor-pin {
            transform: scale(1.1);
            transition: transform 0.2s ease;
        }
    `;
    document.head.appendChild(style);
}

// Initialize everything when the page loads
document.addEventListener('DOMContentLoaded', function() {
    loadLeaflet();
    addCustomMarkerStyles();
    loadDashboardData();
});
</script>