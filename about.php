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
    <h1 class="text-3xl font-bold text-green-800 mb-6">About EcoSound AI Monitor</h1>
    
    <div class="bg-white p-8 rounded-xl shadow-lg mb-8">
        <h2 class="text-2xl font-bold mb-4">Our Mission</h2>
        <p class="text-gray-700 mb-4">
            EcoSound AI Monitor is dedicated to protecting our planet's precious forests through 
            innovative technology. Our mission is to provide forest conservationists, researchers, 
            and authorities with powerful tools to detect and prevent illegal logging activities 
            before they cause irreparable damage to our ecosystems.
        </p>
        
        <h2 class="text-2xl font-bold mb-4 mt-8">How It Works</h2>
        <p class="text-gray-700 mb-4">
            Our system leverages cutting-edge artificial intelligence to analyze audio signals 
            captured by specialized sensors deployed in forest environments. By training our 
            machine learning models on thousands of hours of audio data, we can accurately 
            distinguish between normal forest sounds and those indicative of illegal activities 
            such as chainsaw operation, truck movements, and explosive blasts.
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
            <div class="text-center">
                <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-microphone-alt text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Audio Capture</h3>
                <p class="text-gray-600">Specialized sensors continuously monitor forest environments</p>
            </div>
            
            <div class="text-center">
                <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-brain text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">AI Analysis</h3>
                <p class="text-gray-600">Machine learning models classify sounds in real-time</p>
            </div>
            
            <div class="text-center">
                <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-bell text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Instant Alerts</h3>
                <p class="text-gray-600">Authorities receive immediate notifications of threats</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white p-8 rounded-xl shadow-lg">
        <h2 class="text-2xl font-bold mb-4">The Technology</h2>
        <p class="text-gray-700 mb-4">
            Our sound classification system is built on a Convolutional Neural Network (CNN) 
            architecture that processes audio spectrograms. The model has been trained on a 
            diverse dataset containing thousands of examples of both normal forest sounds and 
            sounds associated with illegal logging activities.
        </p>
        
        <h3 class="text-xl font-bold mb-2 mt-6">Key Features:</h3>
        <ul class="list-disc pl-6 text-gray-700 space-y-2">
            <li>Real-time audio analysis with >90% accuracy</li>
            <li>Continuous monitoring 24/7</li>
            <li>Low false positive rates through advanced filtering</li>
            <li>Scalable deployment across multiple sensor networks</li>
            <li>Comprehensive reporting and analytics dashboard</li>
            <li>Integration with existing forest management systems</li>
        </ul>
        
        <h3 class="text-xl font-bold mb-2 mt-6">Environmental Impact:</h3>
        <p class="text-gray-700 mb-4">
            By enabling rapid response to illegal logging activities, EcoSound AI Monitor helps 
            preserve biodiversity, protect wildlife habitats, and maintain the carbon sequestration 
            capabilities of forests. Our technology contributes to global efforts to combat 
            climate change and protect endangered ecosystems.
        </p>
    </div>
</div>

<?php
include 'includes/footer.php';
?>