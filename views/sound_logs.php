<?php
// Fetch sound events from database
// First, let's check if the sensors table exists
$tableExists = false;
$checkTableQuery = "SHOW TABLES LIKE 'sensors'";
$checkResult = $conn->query($checkTableQuery);
if ($checkResult && $checkResult->num_rows > 0) {
    $tableExists = true;
}

// Prepare the appropriate query based on whether sensors table exists
if ($tableExists) {
    $stmt = $conn->prepare("SELECT se.*, s.location_name as sensor_location FROM sound_events se LEFT JOIN sensors s ON se.location = s.id ORDER BY se.timestamp DESC LIMIT 50");
} else {
    $stmt = $conn->prepare("SELECT *, sensor_location as sensor_location FROM sound_events ORDER BY timestamp DESC LIMIT 50");
}

// Check if prepare was successful
if ($stmt === false) {
    die("Prepare failed: " . $conn->error);
}

$stmt->execute();
$result = $stmt->get_result();
$sound_events = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<div class="bg-white p-6 rounded-xl shadow-lg">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-green-800">Sound Events Logs</h2>
        <div>
            <button onclick="exportLogs()" class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg mr-2">
                <i class="fas fa-download mr-1"></i> Export
            </button>
            <button onclick="refreshLogs()" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg">
                <i class="fas fa-sync-alt mr-1"></i> Refresh
            </button>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200" id="soundEventsTable">
            <thead>
                <tr class="bg-gray-100">
                    <th class="py-2 px-4 border-b text-left">Timestamp</th>
                    <th class="py-2 px-4 border-b text-left">Sound Type</th>
                    <th class="py-2 px-4 border-b text-left">Confidence</th>
                    <th class="py-2 px-4 border-b text-left">Location</th>
                    <th class="py-2 px-4 border-b text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($sound_events) > 0): ?>
                    <?php foreach ($sound_events as $event): ?>
                        <tr>
                            <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($event['timestamp']); ?></td>
                            <td class="py-2 px-4 border-b">
                                <?php 
                                $sound_type = htmlspecialchars($event['sound_type']);
                                $confidence = $event['confidence'];
                                
                                // Color code based on sound type
                                if (in_array($sound_type, ['Chainsaw', 'Explosion', 'Gunshot', 'Loud Noise'])) {
                                    echo "<span class='bg-red-100 text-red-800 py-1 px-2 rounded'>" . $sound_type . "</span>";
                                } elseif (in_array($sound_type, ['Truck', 'Axe Chopping', 'Vehicle', 'Human Activity'])) {
                                    echo "<span class='bg-yellow-100 text-yellow-800 py-1 px-2 rounded'>" . $sound_type . "</span>";
                                } else {
                                    echo "<span class='bg-green-100 text-green-800 py-1 px-2 rounded'>" . $sound_type . "</span>";
                                }
                                ?>
                            </td>
                            <td class="py-2 px-4 border-b">
                                <div class="flex items-center">
                                    <span class="mr-2"><?php echo round($confidence * 100, 1); ?>%</span>
                                    <div class="w-24 bg-gray-200 rounded-full h-2">
                                        <div class="bg-green-600 h-2 rounded-full" style="width: <?php echo ($confidence * 100); ?>%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-2 px-4 border-b">
                                <?php echo $event['sensor_location'] ? htmlspecialchars($event['sensor_location']) : 'Unknown'; ?>
                            </td>
                            <td class="py-2 px-4 border-b">
                                <button onclick="viewDetails(<?php echo $event['id']; ?>)" class="text-blue-600 hover:text-blue-800 mr-2">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <?php if (isset($user) && $user['role'] == 'admin'): ?>
                                    <button onclick="deleteEvent(<?php echo $event['id']; ?>)" class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="py-4 px-4 border-b text-center text-gray-500">
                            No sound events recorded yet.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <div class="mt-4 flex justify-between items-center">
        <div class="text-gray-600">
            Showing <?php echo count($sound_events); ?> of <?php echo count($sound_events); ?> entries
        </div>
        <div class="flex space-x-2">
            <button class="bg-gray-200 hover:bg-gray-300 text-gray-800 py-1 px-3 rounded disabled">
                Previous
            </button>
            <button class="bg-gray-200 hover:bg-gray-300 text-gray-800 py-1 px-3 rounded disabled">
                Next
            </button>
        </div>
    </div>
</div>

<script>
function exportLogs() {
    // Get the table data
    const table = document.getElementById('soundEventsTable');
    const rows = table.querySelectorAll('tbody tr');
    
    // Create CSV content
    let csvContent = 'Timestamp,Sound Type,Confidence,Location\n';
    
    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        if (cells.length >= 4) {
            const timestamp = cells[0].textContent.trim();
            const soundType = cells[1].textContent.trim().replace(/,/g, ''); // Remove commas
            const confidence = cells[2].textContent.trim().replace(/%/g, ''); // Remove percentage sign
            const location = cells[3].textContent.trim().replace(/,/g, ''); // Remove commas
            
            csvContent += `"${timestamp}","${soundType}","${confidence}","${location}"\n`;
        }
    });
    
    // Create a Blob with the CSV content
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    
    // Create a download link
    const link = document.createElement('a');
    link.setAttribute('href', url);
    link.setAttribute('download', 'sound_events_logs_' + new Date().toISOString().slice(0, 10) + '.csv');
    link.style.visibility = 'hidden';
    
    // Append to the document, click, and remove
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

function refreshLogs() {
    location.reload();
}

function viewDetails(eventId) {
    alert('View details for event ID: ' + eventId);
}

function deleteEvent(eventId) {
    if (confirm('Are you sure you want to delete this event?')) {
        alert('Delete functionality would be implemented here for event ID: ' + eventId);
    }
}
</script>