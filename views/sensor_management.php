<div class="bg-white p-6 rounded-xl shadow-lg">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-green-800">Sensor Management</h2>
            <p class="text-gray-600">Monitor and manage environmental monitoring devices</p>
        </div>
        <button id="addSensorBtn" class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
            <i class="fas fa-plus mr-2"></i>Add New Sensor
        </button>
    </div>
    
    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-green-100 border-l-4 border-green-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-green-700">Active Sensors</p>
                    <p class="text-2xl font-bold text-green-800" id="active-sensors">0</p>
                </div>
                <i class="fas fa-check-circle text-green-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-red-100 border-l-4 border-red-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-red-700">Inactive Sensors</p>
                    <p class="text-2xl font-bold text-red-800" id="inactive-sensors">0</p>
                </div>
                <i class="fas fa-times-circle text-red-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-blue-100 border-l-4 border-blue-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-blue-700">Low Battery</p>
                    <p class="text-2xl font-bold text-blue-800" id="low-battery">0</p>
                </div>
                <i class="fas fa-battery-quarter text-blue-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-yellow-100 border-l-4 border-yellow-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-yellow-700">Total Sensors</p>
                    <p class="text-2xl font-bold text-yellow-800" id="total-sensors">0</p>
                </div>
                <i class="fas fa-satellite text-yellow-500 text-3xl"></i>
            </div>
        </div>
    </div>
    
    <!-- Add Sensor Modal -->
    <div id="addSensorModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Add New Sensor</h3>
                <button id="closeModalBtn" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="sensorForm">
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2" for="location_name">
                        Location Name
                    </label>
                    <input 
                        type="text" 
                        id="location_name" 
                        name="location_name" 
                        class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" 
                        placeholder="Enter location name"
                        required
                    >
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 font-bold mb-2" for="latitude">
                            Latitude
                        </label>
                        <input 
                            type="number" 
                            id="latitude" 
                            name="latitude" 
                            step="any"
                            class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" 
                            placeholder="Enter latitude"
                            required
                        >
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-bold mb-2" for="longitude">
                            Longitude
                        </label>
                        <input 
                            type="number" 
                            id="longitude" 
                            name="longitude" 
                            step="any"
                            class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" 
                            placeholder="Enter longitude"
                            required
                        >
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button 
                        type="button" 
                        id="cancelSensorBtn" 
                        class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition duration-300"
                    >
                        Cancel
                    </button>
                    <button 
                        type="submit" 
                        class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-4 rounded-lg transition duration-300"
                    >
                        Add Sensor
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Sensors Table -->
    <div>
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">Sensor Devices</h3>
            <div class="flex space-x-2">
                <input 
                    type="text" 
                    id="searchSensors" 
                    placeholder="Search sensors..." 
                    class="form-input px-3 py-1 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                >
                <button id="refreshSensors" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-1 px-3 rounded">
                    <i class="fas fa-sync"></i>
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="py-2 px-4 border-b text-left">Location</th>
                        <th class="py-2 px-4 border-b text-left">Coordinates</th>
                        <th class="py-2 px-4 border-b text-left">Battery</th>
                        <th class="py-2 px-4 border-b text-left">Last Communication</th>
                        <th class="py-2 px-4 border-b text-left">Status</th>
                        <th class="py-2 px-4 border-b text-left">Actions</th>
                    </tr>
                </thead>
                <tbody id="sensorsTable">
                    <tr>
                        <td colspan="6" class="py-4 px-4 border-b text-center text-gray-500">
                            Loading sensors...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Global variables
let sensors = [];

// DOM elements
const addSensorBtn = document.getElementById('addSensorBtn');
const addSensorModal = document.getElementById('addSensorModal');
const closeModalBtn = document.getElementById('closeModalBtn');
const cancelSensorBtn = document.getElementById('cancelSensorBtn');
const sensorForm = document.getElementById('sensorForm');
const sensorsTable = document.getElementById('sensorsTable');
const refreshSensorsBtn = document.getElementById('refreshSensors');
const searchSensorsInput = document.getElementById('searchSensors');

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    loadSensors();
});

addSensorBtn.addEventListener('click', showAddSensorModal);
closeModalBtn.addEventListener('click', hideAddSensorModal);
cancelSensorBtn.addEventListener('click', hideAddSensorModal);
sensorForm.addEventListener('submit', handleSensorSubmit);
refreshSensorsBtn.addEventListener('click', loadSensors);
searchSensorsInput.addEventListener('input', filterSensors);

// Show add sensor modal
function showAddSensorModal() {
    addSensorModal.classList.remove('hidden');
    addSensorModal.classList.add('flex');
}

// Hide add sensor modal
function hideAddSensorModal() {
    addSensorModal.classList.add('hidden');
    addSensorModal.classList.remove('flex');
    sensorForm.reset();
}

// Handle sensor form submission
function handleSensorSubmit(e) {
    e.preventDefault();
    
    const formData = new FormData(sensorForm);
    const sensorData = {
        location_name: formData.get('location_name'),
        latitude: parseFloat(formData.get('latitude')),
        longitude: parseFloat(formData.get('longitude'))
    };
    
    // Send data to API
    fetch('/Ecosound/api/manage_sensors.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(sensorData)
    })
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
        if (data.success) {
            alert('Sensor created successfully!');
            hideAddSensorModal();
            loadSensors(); // Refresh the sensor list
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while creating the sensor.');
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
            updateSensorsTable();
            updateStats();
        })
        .catch(error => {
            console.error('Error loading sensors:', error);
            sensorsTable.innerHTML = '<tr><td colspan="6" class="py-4 px-4 border-b text-center text-red-500">Error loading sensors</td></tr>';
        });
}

// Update sensors table
function updateSensorsTable() {
    if (sensors.length === 0) {
        sensorsTable.innerHTML = '<tr><td colspan="6" class="py-4 px-4 border-b text-center text-gray-500">No sensors found</td></tr>';
        return;
    }
    
    sensorsTable.innerHTML = '';
    
    sensors.forEach(sensor => {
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
            <td class="py-2 px-4 border-b">${parseFloat(sensor.latitude).toFixed(6)}, ${parseFloat(sensor.longitude).toFixed(6)}</td>
            <td class="py-2 px-4 border-b">
                <span class="px-2 py-1 rounded text-xs font-bold ${batteryColor}">
                    ${sensor.battery_level}%
                </span>
            </td>
            <td class="py-2 px-4 border-b">${sensor.last_communication ? new Date(sensor.last_communication).toLocaleString() : 'Never'}</td>
            <td class="py-2 px-4 border-b">
                <span class="px-2 py-1 rounded text-xs font-bold ${statusColor}">
                    ${sensor.status.charAt(0).toUpperCase() + sensor.status.slice(1)}
                </span>
            </td>
            <td class="py-2 px-4 border-b">
                <button onclick="editSensor(${sensor.id})" class="text-blue-600 hover:text-blue-800 mr-2">
                    <i class="fas fa-edit"></i>
                </button>
                <button onclick="deleteSensor(${sensor.id})" class="text-red-600 hover:text-red-800">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        sensorsTable.appendChild(row);
    });
}

// Filter sensors based on search input
function filterSensors() {
    const searchTerm = searchSensorsInput.value.toLowerCase();
    const filteredSensors = sensors.filter(sensor => 
        sensor.location_name.toLowerCase().includes(searchTerm)
    );
    
    // Temporarily replace sensors array with filtered results
    const originalSensors = sensors;
    sensors = filteredSensors;
    updateSensorsTable();
    sensors = originalSensors;
}

// Update statistics
function updateStats() {
    document.getElementById('total-sensors').textContent = sensors.length;
    
    const activeSensors = sensors.filter(sensor => sensor.status === 'active').length;
    document.getElementById('active-sensors').textContent = activeSensors;
    
    const inactiveSensors = sensors.length - activeSensors;
    document.getElementById('inactive-sensors').textContent = inactiveSensors;
    
    const lowBatterySensors = sensors.filter(sensor => sensor.battery_level < 30).length;
    document.getElementById('low-battery').textContent = lowBatterySensors;
}

// Edit sensor (placeholder)
function editSensor(sensorId) {
    alert('Edit functionality would be implemented here. Sensor ID: ' + sensorId);
}

// Delete sensor
function deleteSensor(sensorId) {
    if (confirm('Are you sure you want to delete this sensor?')) {
        fetch(`/Ecosound/api/manage_sensors.php?id=${sensorId}`, {
            method: 'DELETE'
        })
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
            if (data.success) {
                alert('Sensor deleted successfully!');
                loadSensors(); // Refresh the sensor list
            } else {
                alert('Error: ' + data.error);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the sensor.');
        });
    }
}
</script>