<div class="bg-white p-6 rounded-xl shadow-lg">
    <h2 class="text-2xl font-bold text-green-800 mb-6">Analytics & Reports</h2>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-gray-50 p-6 rounded-lg">
            <h3 class="text-xl font-bold mb-4">Sound Type Distribution</h3>
            <canvas id="soundTypeChart" height="300"></canvas>
        </div>
        
        <div class="bg-gray-50 p-6 rounded-lg">
            <h3 class="text-xl font-bold mb-4">Daily Detection Trend</h3>
            <canvas id="dailyTrendChart" height="300"></canvas>
        </div>
    </div>
    
    <div class="bg-gray-50 p-6 rounded-lg mb-8">
        <h3 class="text-xl font-bold mb-4">Monthly Illegal Activity Report</h3>
        <canvas id="monthlyReportChart" height="100"></canvas>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow">
            <div class="text-center">
                <p class="text-3xl font-bold text-red-600">24</p>
                <p class="text-gray-600">Chainsaw Detections</p>
            </div>
        </div>
        
        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow">
            <div class="text-center">
                <p class="text-3xl font-bold text-yellow-600">42</p>
                <p class="text-gray-600">Vehicle Movements</p>
            </div>
        </div>
        
        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow">
            <div class="text-center">
                <p class="text-3xl font-bold text-green-600">128</p>
                <p class="text-gray-600">Normal Sounds</p>
            </div>
        </div>
    </div>
</div>

<script>
// Sound Type Distribution Chart
const soundTypeCtx = document.getElementById('soundTypeChart').getContext('2d');
const soundTypeChart = new Chart(soundTypeCtx, {
    type: 'pie',
    data: {
        labels: ['Chainsaw', 'Truck', 'Axe Chopping', 'Explosion', 'Normal'],
        datasets: [{
            data: [24, 18, 12, 3, 85],
            backgroundColor: [
                '#EF4444',
                '#F59E0B',
                '#F59E0B',
                '#EF4444',
                '#10B981'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
            }
        }
    }
});

// Daily Trend Chart
const dailyTrendCtx = document.getElementById('dailyTrendChart').getContext('2d');
const dailyTrendChart = new Chart(dailyTrendCtx, {
    type: 'line',
    data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [{
            label: 'Detections',
            data: [12, 19, 15, 17, 22, 8, 5],
            borderColor: '#10B981',
            backgroundColor: 'rgba(16, 185, 129, 0.1)',
            tension: 0.3,
            fill: true
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Monthly Report Chart
const monthlyReportCtx = document.getElementById('monthlyReportChart').getContext('2d');
const monthlyReportChart = new Chart(monthlyReportCtx, {
    type: 'bar',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
            label: 'Illegal Activities',
            data: [5, 8, 12, 7, 15, 22, 18, 14, 9, 6, 4, 3],
            backgroundColor: '#EF4444',
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
</script>