<div class="bg-white p-6 rounded-xl shadow-lg">
    <h2 class="text-2xl font-bold text-green-800 mb-6">Responsive Sidebar Demo</h2>
    
    <div class="mb-6">
        <p class="text-gray-700 mb-4">
            This page demonstrates the responsive sidebar implementation with collapsible behavior on mobile 
            and persistent visibility on desktop.
        </p>
        
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
            <h3 class="font-bold text-blue-800 mb-2">Sidebar Features:</h3>
            <ul class="list-disc pl-5 text-blue-700">
                <li>Collapsible on mobile with hamburger toggle</li>
                <li>Persistent visibility on desktop</li>
                <li>Dark background (bg-green-800) with white text</li>
                <li>Hover effects with lighter background</li>
                <li>Smooth transitions and animations</li>
                <li>Active state highlighting</li>
                <li>Scrollable for overflow content</li>
            </ul>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-gray-50 p-6 rounded-lg">
            <h3 class="text-xl font-bold mb-4">Desktop View</h3>
            <p class="text-gray-700 mb-4">
                On desktop screens, the sidebar remains visible at all times on the left side of the screen.
                It maintains a fixed width and position, providing easy access to navigation items.
            </p>
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 h-64 flex items-center justify-center">
                <div class="text-center">
                    <i class="fas fa-desktop text-4xl text-gray-400 mb-2"></i>
                    <p class="text-gray-500">Desktop Layout Preview</p>
                </div>
            </div>
        </div>
        
        <div class="bg-gray-50 p-6 rounded-lg">
            <h3 class="text-xl font-bold mb-4">Mobile View</h3>
            <p class="text-gray-700 mb-4">
                On mobile screens, the sidebar collapses and can be toggled with a hamburger menu.
                This saves screen space while maintaining full functionality.
            </p>
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 h-64 flex items-center justify-center">
                <div class="text-center">
                    <i class="fas fa-mobile-alt text-4xl text-gray-400 mb-2"></i>
                    <p class="text-gray-500">Mobile Layout Preview</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-green-50 border-l-4 border-green-500 p-4">
        <h3 class="font-bold text-green-800 mb-2">Implementation Notes:</h3>
        <ul class="list-disc pl-5 text-green-700">
            <li>Uses Tailwind CSS for styling with responsive breakpoints</li>
            <li>Implements smooth transitions for toggle animations</li>
            <li>Follows accessibility guidelines for interactive elements</li>
            <li>Supports keyboard navigation</li>
            <li>Optimized for touch interfaces on mobile devices</li>
        </ul>
    </div>
</div>

<!-- Mobile sidebar toggle button (normally in header) -->
<div class="md:hidden fixed bottom-4 right-4 z-50">
    <button id="mobileSidebarToggle" class="bg-green-800 text-white p-3 rounded-full shadow-lg">
        <i class="fas fa-bars"></i>
    </button>
</div>

<script>
// Mobile sidebar toggle functionality demo
document.addEventListener('DOMContentLoaded', function() {
    const toggleButton = document.getElementById('mobileSidebarToggle');
    
    if (toggleButton) {
        toggleButton.addEventListener('click', function() {
            // In a real implementation, this would toggle the sidebar visibility
            alert('In a real implementation, this would toggle the mobile sidebar!');
        });
    }
});
</script>