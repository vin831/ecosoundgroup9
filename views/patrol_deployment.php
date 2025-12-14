<div class="bg-white p-6 rounded-xl shadow-lg">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-green-800">Patrol Deployment Management</h2>
            <p class="text-gray-600">Assign officers to respond to detected incidents</p>
        </div>
    </div>
    
    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-blue-100 border-l-4 border-blue-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-blue-700">Active Assignments</p>
                    <p class="text-2xl font-bold text-blue-800" id="active-assignments">0</p>
                </div>
                <i class="fas fa-tasks text-blue-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-green-100 border-l-4 border-green-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-green-700">Officers Available</p>
                    <p class="text-2xl font-bold text-green-800" id="available-officers">0</p>
                </div>
                <i class="fas fa-user-check text-green-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-yellow-100 border-l-4 border-yellow-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-yellow-700">Pending Responses</p>
                    <p class="text-2xl font-bold text-yellow-800" id="pending-responses">0</p>
                </div>
                <i class="fas fa-clock text-yellow-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-red-100 border-l-4 border-red-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-red-700">High Priority</p>
                    <p class="text-2xl font-bold text-red-800" id="high-priority">0</p>
                </div>
                <i class="fas fa-exclamation-triangle text-red-500 text-3xl"></i>
            </div>
        </div>
    </div>
    
    <!-- Assignment Form -->
    <div class="bg-gray-50 p-6 rounded-lg mb-8">
        <h3 class="text-xl font-bold mb-4">Assign Officer to Incident</h3>
        <form id="assignmentForm" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="incident_id">
                    Incident
                </label>
                <select id="incident_id" name="incident_id" class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required>
                    <option value="">Select an incident</option>
                    <!-- Options will be populated dynamically -->
                </select>
            </div>
            
            <div>
                <label class="block text-gray-700 font-bold mb-2" for="officer_id">
                    Officer
                </label>
                <select id="officer_id" name="officer_id" class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required>
                    <option value="">Select an officer</option>
                    <!-- Options will be populated dynamically -->
                </select>
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-gray-700 font-bold mb-2" for="notes">
                    Assignment Notes
                </label>
                <textarea id="notes" name="notes" rows="3" class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Add any relevant notes for this assignment..."></textarea>
            </div>
            
            <div class="md:col-span-2">
                <button type="submit" class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-paper-plane mr-2"></i>Assign Officer
                </button>
            </div>
        </form>
    </div>
    
    <!-- Active Assignments Table -->
    <div>
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">Active Patrol Assignments</h3>
            <button id="refreshAssignments" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-sync mr-1"></i>Refresh
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="py-2 px-4 border-b text-left">Incident</th>
                        <th class="py-2 px-4 border-b text-left">Officer</th>
                        <th class="py-2 px-4 border-b text-left">Assigned By</th>
                        <th class="py-2 px-4 border-b text-left">Date Assigned</th>
                        <th class="py-2 px-4 border-b text-left">Status</th>
                        <th class="py-2 px-4 border-b text-left">Actions</th>
                    </tr>
                </thead>
                <tbody id="assignmentsTable">
                    <tr>
                        <td colspan="6" class="py-4 px-4 border-b text-center text-gray-500">
                            Loading assignments...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Global variables
let assignments = [];
let officers = [];
let incidents = [];

// DOM elements
const assignmentForm = document.getElementById('assignmentForm');
const assignmentsTable = document.getElementById('assignmentsTable');
const refreshAssignmentsBtn = document.getElementById('refreshAssignments');

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    loadAssignments();
    loadOfficers();
    loadIncidents();
});

assignmentForm.addEventListener('submit', handleAssignmentSubmit);
refreshAssignmentsBtn.addEventListener('click', loadAssignments);

// Handle assignment form submission
function handleAssignmentSubmit(e) {
    e.preventDefault();
    
    const formData = new FormData(assignmentForm);
    const assignmentData = {
        incident_id: parseInt(formData.get('incident_id')),
        officer_id: parseInt(formData.get('officer_id')),
        assigned_by: <?php echo $_SESSION['user_id']; ?>,
        notes: formData.get('notes')
    };
    
    // Validate form data
    if (!assignmentData.incident_id || !assignmentData.officer_id) {
        alert('Please select both an incident and an officer.');
        return;
    }
    
    // Send data to API
    fetch('/Ecosound/api/manage_patrol.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(assignmentData)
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
            alert('Officer assigned successfully!');
            assignmentForm.reset();
            loadAssignments(); // Refresh the assignments list
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while assigning the officer.');
    });
}

// Load patrol assignments from API
function loadAssignments() {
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
            updateAssignmentsTable();
            updateStats();
        })
        .catch(error => {
            console.error('Error loading assignments:', error);
            assignmentsTable.innerHTML = '<tr><td colspan="6" class="py-4 px-4 border-b text-center text-red-500">Error loading assignments</td></tr>';
        });
}

// Load available officers from API
function loadOfficers() {
    fetch('/Ecosound/api/manage_users.php')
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
            // Filter for officers who can be assigned
            officers = data.filter(user => 
                ['admin', 'forest_ranger'].includes(user.role)
            );
            updateOfficersDropdown();
        })
        .catch(error => {
            console.error('Error loading officers:', error);
        });
}

// Load recent incidents from API
function loadIncidents() {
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
            // Filter for high priority incidents
            incidents = data.filter(event => 
                ['Chainsaw', 'Explosion', 'Gunshot'].includes(event.sound_type)
            ).slice(0, 10); // Limit to 10 most recent
            updateIncidentsDropdown();
        })
        .catch(error => {
            console.error('Error loading incidents:', error);
        });
}

// Update assignments table
function updateAssignmentsTable() {
    if (assignments.length === 0) {
        assignmentsTable.innerHTML = '<tr><td colspan="6" class="py-4 px-4 border-b text-center text-gray-500">No assignments found</td></tr>';
        return;
    }
    
    assignmentsTable.innerHTML = '';
    
    assignments.forEach(assignment => {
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
            case 'completed':
                statusColor = 'bg-green-100 text-green-800';
                statusText = 'Completed';
                break;
        }
        
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="py-2 px-4 border-b">${assignment.incident_details || 'Unknown Incident'}</td>
            <td class="py-2 px-4 border-b">${assignment.officer_name || 'Unknown Officer'}</td>
            <td class="py-2 px-4 border-b">${assignment.assigned_by_name || 'System'}</td>
            <td class="py-2 px-4 border-b">${new Date(assignment.date_assigned).toLocaleString()}</td>
            <td class="py-2 px-4 border-b">
                <span class="px-2 py-1 rounded text-xs font-bold ${statusColor}">
                    ${statusText}
                </span>
            </td>
            <td class="py-2 px-4 border-b">
                <button onclick="updateAssignmentStatus(${assignment.id}, 'in_progress')" class="text-blue-600 hover:text-blue-800 mr-2 text-xs">
                    Start
                </button>
                <button onclick="updateAssignmentStatus(${assignment.id}, 'completed')" class="text-green-600 hover:text-green-800 text-xs">
                    Complete
                </button>
            </td>
        `;
        assignmentsTable.appendChild(row);
    });
}

// Update officers dropdown
function updateOfficersDropdown() {
    const officerSelect = document.getElementById('officer_id');
    officerSelect.innerHTML = '<option value="">Select an officer</option>';
    
    officers.forEach(officer => {
        const option = document.createElement('option');
        option.value = officer.id;
        option.textContent = `${officer.fullname} (${formatRole(officer.role)})`;
        officerSelect.appendChild(option);
    });
}

// Update incidents dropdown
function updateIncidentsDropdown() {
    const incidentSelect = document.getElementById('incident_id');
    incidentSelect.innerHTML = '<option value="">Select an incident</option>';
    
    incidents.forEach(incident => {
        const option = document.createElement('option');
        option.value = incident.id;
        option.textContent = `${incident.sound_type} at ${incident.location || 'Unknown Location'} (${(incident.confidence * 100).toFixed(1)}% confidence)`;
        incidentSelect.appendChild(option);
    });
}

// Format role for display
function formatRole(role) {
    const roleMap = {
        'admin': 'Administrator',
        'forest_ranger': 'Forest Ranger'
    };
    return roleMap[role] || role;
}

// Update statistics
function updateStats() {
    document.getElementById('active-assignments').textContent = assignments.filter(a => a.status !== 'completed').length;
    document.getElementById('available-officers').textContent = officers.length;
    document.getElementById('pending-responses').textContent = assignments.filter(a => a.status === 'assigned').length;
    document.getElementById('high-priority').textContent = assignments.filter(a => a.priority === 'high').length;
}

// Update assignment status
function updateAssignmentStatus(assignmentId, newStatus) {
    const statusData = {
        status: newStatus
    };
    
    fetch(`/api/manage_patrol.php?id=${assignmentId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(statusData)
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
            alert('Assignment status updated successfully!');
            loadAssignments(); // Refresh the assignments list
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while updating the assignment status.');
    });
}
</script>