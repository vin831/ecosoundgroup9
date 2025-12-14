<?php
session_start();
include 'includes/header.php';
?>
<style>
main {
    background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://i0.wp.com/palawan-news.com/wp-content/uploads/2020/07/denr-logo-0716.jpg?w=720&ssl=1') no-repeat center center fixed;
    background-size: cover;
}
</style>

<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold text-green-800 mb-6">Frequently Asked Questions</h1>
    
    <div class="bg-white p-8 rounded-xl shadow-lg">
        <div class="space-y-6">
            <div class="border-b border-gray-200 pb-6">
                <h2 class="text-xl font-bold mb-2">What is EcoSound AI Monitor?</h2>
                <p class="text-gray-700">
                    EcoSound AI Monitor is an advanced environmental protection system that uses artificial 
                    intelligence to detect illegal logging activities and other harmful sounds in forest 
                    environments. Our technology helps conservationists and authorities respond quickly 
                    to threats before they cause significant damage.
                </p>
            </div>
            
            <div class="border-b border-gray-200 pb-6">
                <h2 class="text-xl font-bold mb-2">How does the AI sound detection work?</h2>
                <p class="text-gray-700">
                    Our system uses a Convolutional Neural Network (CNN) trained on thousands of hours 
                    of audio data. The AI analyzes audio spectrograms to distinguish between normal 
                    forest sounds (birds, wind, insects) and sounds indicating illegal activities 
                    (chainsaws, trucks, explosions). The model achieves over 90% accuracy in real-world 
                    conditions.
                </p>
            </div>
            
            <div class="border-b border-gray-200 pb-6">
                <h2 class="text-xl font-bold mb-2">What types of sounds can the system detect?</h2>
                <p class="text-gray-700">
                    Our AI model can detect a wide range of sounds including:
                </p>
                <ul class="list-disc pl-6 text-gray-700 mt-2 space-y-1">
                    <li>Chainsaw operation</li>
                    <li>Truck and vehicle movement</li>
                    <li>Axe chopping</li>
                    <li>Explosions or blasting</li>
                    <li>Normal forest ambiance (birds, wind, insects)</li>
                </ul>
            </div>
            
            <div class="border-b border-gray-200 pb-6">
                <h2 class="text-xl font-bold mb-2">How accurate is the system?</h2>
                <p class="text-gray-700">
                    Our AI model achieves over 90% accuracy in controlled tests and approximately 85% 
                    accuracy in real-world forest environments. We continuously improve our model 
                    through ongoing training with new data to increase accuracy and reduce false positives.
                </p>
            </div>
            
            <div class="border-b border-gray-200 pb-6">
                <h2 class="text-xl font-bold mb-2">How often does the system check for sounds?</h2>
                <p class="text-gray-700">
                    The system continuously monitors audio streams 24/7. Analysis occurs in real-time 
                    with new detections reported every few seconds. Critical alerts are sent immediately 
                    when dangerous sounds are detected.
                </p>
            </div>
            
            <div class="border-b border-gray-200 pb-6">
                <h2 class="text-xl font-bold mb-2">Can I use the system for my research project?</h2>
                <p class="text-gray-700">
                    Yes! We offer research partnerships and API access for qualified researchers and 
                    institutions. Please contact our team to discuss your specific needs and how 
                    EcoSound AI Monitor can support your conservation efforts.
                </p>
            </div>
            
            <div class="border-b border-gray-200 pb-6">
                <h2 class="text-xl font-bold mb-2">How do I deploy sensors in my forest area?</h2>
                <p class="text-gray-700">
                    Our team provides comprehensive deployment services including site assessment, 
                    sensor installation, and system configuration. We recommend placing sensors every 
                    500-1000 meters for optimal coverage depending on terrain and vegetation density. 
                    Contact us for a customized deployment plan.
                </p>
            </div>
            
            <div>
                <h2 class="text-xl font-bold mb-2">What happens when a threat is detected?</h2>
                <p class="text-gray-700">
                    When our system detects a potential threat, it immediately logs the event and 
                    sends alerts through multiple channels:
                </p>
                <ul class="list-disc pl-6 text-gray-700 mt-2 space-y-1">
                    <li>In-app notifications on the dashboard</li>
                    <li>Email alerts to designated personnel</li>
                    <li>SMS notifications (optional)</li>
                    <li>Integration with existing alert systems (API)</li>
                </ul>
                <p class="text-gray-700 mt-2">
                    All events are stored in our database with timestamps, confidence scores, and 
                    location data for further analysis and reporting.
                </p>
            </div>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>