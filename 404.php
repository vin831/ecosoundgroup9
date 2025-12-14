<?php
include 'includes/header.php';
?>
<style>
main {
    background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://i0.wp.com/palawan-news.com/wp-content/uploads/2020/07/denr-logo-0716.jpg?w=720&ssl=1') no-repeat center center fixed;
    background-size: cover;
}
</style>

<div class="max-w-2xl mx-auto text-center py-16">
    <div class="text-6xl font-bold text-green-600 mb-4">404</div>
    <h1 class="text-3xl font-bold text-gray-800 mb-4">Page Not Found</h1>
    <p class="text-gray-600 mb-8">
        Sorry, the page you are looking for could not be found.
    </p>
    <div class="flex justify-center gap-4">
        <a href="index.php" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
            Go Home
        </a>
        <a href="javascript:history.back()" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
            Go Back
        </a>
    </div>
</div>

<?php
include 'includes/footer.php';
?>