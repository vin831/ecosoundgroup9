<?php
// Simple and reliable path - should work from views directory
require_once '../includes/auth.php';

// Ensure only admins can access this page
require_admin();
?>

<div class="bg-white p-6 rounded-xl shadow-lg">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-green-800">User Management</h2>
            <p class="text-gray-600">Manage system users and their roles</p>
        </div>
        <button id="addUserBtn" class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
            <i class="fas fa-plus mr-2"></i>Add New User
        </button>
    </div>
    
    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-green-100 border-l-4 border-green-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-green-700">Total Users</p>
                    <p class="text-2xl font-bold text-green-800" id="total-users">0</p>
                </div>
                <i class="fas fa-users text-green-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-blue-100 border-l-4 border-blue-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-blue-700">Forest Rangers</p>
                    <p class="text-2xl font-bold text-blue-800" id="rangers">0</p>
                </div>
                <i class="fas fa-tree text-blue-500 text-3xl"></i>
            </div>
        </div>
        
        <div class="bg-purple-100 border-l-4 border-purple-500 p-4 rounded">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-purple-700">Admin Users</p>
                    <p class="text-2xl font-bold text-purple-800" id="admin-users">0</p>
                </div>
                <i class="fas fa-user-shield text-purple-500 text-3xl"></i>
            </div>
        </div>
    </div>
    
    <!-- Add User Modal -->
    <div id="addUserModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Add New User</h3>
                <button id="closeModalBtn" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="userForm">
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2" for="fullname">
                        Full Name
                    </label>
                    <input 
                        type="text" 
                        id="fullname" 
                        name="fullname" 
                        class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" 
                        placeholder="Enter full name"
                        required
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
                        class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" 
                        placeholder="Enter email"
                        required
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
                        class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" 
                        placeholder="Enter username"
                        required
                    >
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2" for="role">
                        Role
                    </label>
                    <select 
                        id="role" 
                        name="role" 
                        class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                        required
                    >
                        <option value="">Select a role</option>
                        <option value="admin">Administrator</option>
                        <option value="forest_ranger">Forest Ranger</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2" for="password">
                        Password
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" 
                        placeholder="Enter password"
                        required
                    >
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button 
                        type="button" 
                        id="cancelUserBtn" 
                        class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition duration-300"
                    >
                        Cancel
                    </button>
                    <button 
                        type="submit" 
                        class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-4 rounded-lg transition duration-300"
                    >
                        Add User
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Users Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg overflow-hidden">
            <thead class="bg-green-700 text-white">
                <tr>
                    <th class="py-3 px-4 text-left">ID</th>
                    <th class="py-3 px-4 text-left">Full Name</th>
                    <th class="py-3 px-4 text-left">Username</th>
                    <th class="py-3 px-4 text-left">Email</th>
                    <th class="py-3 px-4 text-left">Role</th>
                    <th class="py-3 px-4 text-left">Created At</th>
                    <th class="py-3 px-4 text-left">Actions</th>
                </tr>
            </thead>
            <tbody id="usersTableBody" class="divide-y divide-gray-200">
                <!-- User rows will be populated by JavaScript -->
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="flex justify-between items-center mt-6">
        <div>
            <p class="text-gray-600">Showing <span id="showingFrom">0</span> to <span id="showingTo">0</span> of <span id="totalRecords">0</span> entries</p>
        </div>
        <div class="flex space-x-2">
            <button id="prevPage" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg transition duration-300 disabled:opacity-50" disabled>
                Previous
            </button>
            <button id="nextPage" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg transition duration-300 disabled:opacity-50" disabled>
                Next
            </button>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold">Edit User</h3>
            <button id="closeEditModalBtn" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form id="editUserForm">
            <input type="hidden" id="editUserId" name="id">
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2" for="editFullname">
                    Full Name
                </label>
                <input 
                    type="text" 
                    id="editFullname" 
                    name="fullname" 
                    class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" 
                    placeholder="Enter full name"
                    required
                >
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2" for="editEmail">
                    Email Address
                </label>
                <input 
                    type="email" 
                    id="editEmail" 
                    name="email" 
                    class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" 
                    placeholder="Enter email"
                    required
                >
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2" for="editUsername">
                    Username
                </label>
                <input 
                    type="text" 
                    id="editUsername" 
                    name="username" 
                    class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" 
                    placeholder="Enter username"
                    required
                >
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2" for="editRole">
                    Role
                </label>
                <select 
                    id="editRole" 
                    name="role" 
                    class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                    required
                >
                    <option value="">Select a role</option>
                    <option value="admin">Administrator</option>
                    <option value="forest_ranger">Forest Ranger</option>
                </select>
            </div>
            
            <div class="flex justify-end space-x-3">
                <button 
                    type="button" 
                    id="cancelEditUserBtn" 
                    class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition duration-300"
                >
                    Cancel
                </button>
                <button 
                    type="submit" 
                    class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-4 rounded-lg transition duration-300"
                >
                    Update User
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Load users when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadUsers();
});

// Load users from API
function loadUsers() {
    fetch('/Ecosound/api/manage_users.php')
        .then(response => response.json())
        .then(users => {
            displayUsers(users);
        })
        .catch(error => {
            console.error('Error loading users:', error);
            alert('Error loading users: ' + error.message);
        });
}

// Display users in the table
function displayUsers(users) {
    const tbody = document.getElementById('usersTableBody');
    tbody.innerHTML = '';
    
    users.forEach(user => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="py-3 px-4">${user.id}</td>
            <td class="py-3 px-4">${user.fullname}</td>
            <td class="py-3 px-4">${user.username}</td>
            <td class="py-3 px-4">${user.email}</td>
            <td class="py-3 px-4">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${
                    user.role === 'admin' 
                        ? 'bg-purple-100 text-purple-800' 
                        : 'bg-green-100 text-green-800'
                }">
                    ${user.role === 'admin' ? 'Administrator' : 'Forest Ranger'}
                </span>
            </td>
            <td class="py-3 px-4">${user.created_at}</td>
            <td class="py-3 px-4">
                <button onclick="editUser(${user.id})" class="text-indigo-600 hover:text-indigo-900 mr-3">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button onclick="deleteUser(${user.id})" class="text-red-600 hover:text-red-900">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </td>
        `;
        tbody.appendChild(row);
    });
}
</script>