<?php
// Get user details
$stmt = $conn->prepare("SELECT fullname, email, username, role FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user_details = $result->fetch_assoc();
$stmt->close();
?>

<div class="bg-white p-6 rounded-xl shadow-lg">
    <h2 class="text-2xl font-bold text-green-800 mb-6">Account Settings</h2>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <form id="profileForm">
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2" for="fullname">
                        Full Name
                    </label>
                    <input 
                        type="text" 
                        id="fullname" 
                        name="fullname" 
                        value="<?php echo htmlspecialchars($user_details['fullname']); ?>" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2" for="email">
                        Email Address
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="<?php echo htmlspecialchars($user_details['email']); ?>" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2" for="username">
                        Username
                    </label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        value="<?php echo htmlspecialchars($user_details['username']); ?>" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                        readonly
                    >
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2" for="role">
                        Role
                    </label>
                    <input 
                        type="text" 
                        id="role" 
                        name="role" 
                        value="<?php echo ucfirst(htmlspecialchars($user_details['role'])); ?>" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                        readonly
                    >
                </div>
                
                <button 
                    type="submit" 
                    class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-6 rounded-lg transition duration-300"
                >
                    Update Profile
                </button>
            </form>
        </div>
        
        <div>
            <div class="bg-gray-50 p-6 rounded-lg mb-6">
                <h3 class="text-lg font-bold mb-4">Change Password</h3>
                <form id="passwordForm">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2" for="current_password">
                            Current Password
                        </label>
                        <input 
                            type="password" 
                            id="current_password" 
                            name="current_password" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                        >
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2" for="new_password">
                            New Password
                        </label>
                        <input 
                            type="password" 
                            id="new_password" 
                            name="new_password" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                        >
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2" for="confirm_password">
                            Confirm New Password
                        </label>
                        <input 
                            type="password" 
                            id="confirm_password" 
                            name="confirm_password" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                        >
                    </div>
                    
                    <button 
                        type="submit" 
                        class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-6 rounded-lg transition duration-300"
                    >
                        Change Password
                    </button>
                </form>
            </div>
            
            <div class="bg-red-50 p-6 rounded-lg">
                <h3 class="text-lg font-bold mb-4 text-red-800">Danger Zone</h3>
                <p class="text-red-700 mb-4">
                    Permanently delete your account and all associated data. This action cannot be undone.
                </p>
                <button 
                    onclick="deleteAccount()" 
                    class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-lg transition duration-300"
                >
                    Delete Account
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get form data
    const formData = new FormData(this);
    
    // Send AJAX request
    fetch('/Ecosound/api/update_profile.php', {
        method: 'POST',
        body: formData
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
            // Show success message
            alert(data.message);
            // Reload the page to show updated data
            location.reload();
        } else {
            // Show error message
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while updating profile');
    });
});

document.getElementById('passwordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get form data
    const formData = new FormData(this);
    
    // Validate passwords
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    if (newPassword !== confirmPassword) {
        alert('New password and confirmation do not match');
        return;
    }
    
    // Send AJAX request
    fetch('/Ecosound/api/change_password.php', {
        method: 'POST',
        body: formData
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
            // Show success message
            alert(data.message);
            // Reset form
            document.getElementById('passwordForm').reset();
        } else {
            // Show error message
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while changing password');
    });
});

function deleteAccount() {
    if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
        alert('Account deletion functionality would be implemented here');
    }
}
</script>