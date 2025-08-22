<?php 
// Start session
session_start();

// Include database connection
include('includes/db.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Management System</title>
    <!-- Include Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Poppins:wght@600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Roboto', sans-serif; }
        h1, h2, h3 { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-100">

    <!-- Include Navbar -->
    <?php include('includes/navbar.php'); ?>

    <!-- Hero Section with Full Width and No Gap -->
    <section class="bg-gradient-to-r from-blue-600 to-blue-800 py-32">
        <div class="container mx-auto text-center">
            <h1 class="text-5xl font-bold text-white mb-4">Welcome to the Task Manager</h1>
            <p class="text-xl text-white mb-8">Manage your tasks efficiently with ease, and stay organized.</p>
            <a href="#how-it-works" class="bg-white text-blue-600 py-3 px-8 rounded-full text-lg font-semibold hover:bg-gray-200 transition duration-300">Learn How It Works</a>
        </div>
    </section>

    <!-- About This Task Manager -->
    <section class="py-16 bg-gray-50" id="about">
        <div class="container mx-auto px-6 text-center max-w-screen-xl">
            <h2 class="text-3xl font-semibold text-gray-700 mb-8">About This Task Manager</h2>
            <p class="text-lg text-gray-600 mb-6">
                This Task Manager is a personal project developed as part of CSE333: Software Engineering for course completion. It helps users efficiently manage their daily tasks by allowing them to add, track, and update tasks seamlessly.
            </p>
        </div>
    </section>

<!-- How the Task Manager Works -->
<section id="how-it-works" class="py-16 bg-white">
    <div class="container mx-auto px-6 text-center max-w-screen-xl">
        <h2 class="text-3xl font-semibold text-gray-700 mb-8">How It Works</h2>
        <p class="text-lg text-gray-600 mb-12">This Task Manager system is easy to use and provides powerful features to keep your tasks on track. Here's how it works:</p>

        <!-- Steps Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Step 1 -->
            <div class="bg-blue-50 p-8 rounded-lg shadow-lg hover:shadow-xl transition duration-300 transform hover:scale-105">
                <div class="flex items-center justify-center mb-6">
                    <div class="w-16 h-16 bg-blue-600 text-white flex items-center justify-center rounded-full font-bold text-2xl">
                        1
                    </div>
                </div>
                <h3 class="text-xl font-semibold text-gray-700 mb-4">Add New Tasks</h3>
                <p class="text-gray-600">Create tasks with descriptions, deadlines, and priority levels. Organize them based on your needs.</p>
            </div>

            <!-- Step 2 -->
            <div class="bg-green-50 p-8 rounded-lg shadow-lg hover:shadow-xl transition duration-300 transform hover:scale-105">
                <div class="flex items-center justify-center mb-6">
                    <div class="w-16 h-16 bg-green-600 text-white flex items-center justify-center rounded-full font-bold text-2xl">
                        2
                    </div>
                </div>
                <h3 class="text-xl font-semibold text-gray-700 mb-4">Track & Organize Tasks</h3>
                <p class="text-gray-600">View your tasks in different statuses, such as "In Progress", "Upcoming", or "Completed". Keep track of everything effortlessly.</p>
            </div>

            <!-- Step 3 -->
            <div class="bg-yellow-50 p-8 rounded-lg shadow-lg hover:shadow-xl transition duration-300 transform hover:scale-105">
                <div class="flex items-center justify-center mb-6">
                    <div class="w-16 h-16 bg-yellow-600 text-white flex items-center justify-center rounded-full font-bold text-2xl">
                        3
                    </div>
                </div>
                <h3 class="text-xl font-semibold text-gray-700 mb-4">Stay on Top of Deadlines</h3>
                <p class="text-gray-600">Set due dates and manage tasks effectively. The Task Manager ensures that you stay organized and complete your work on time.</p>
            </div>
        </div>
    </div>
</section>


<!-- Key Features -->
<section id="key-features" class="py-16 bg-gray-50">
    <div class="container mx-auto px-6 text-center max-w-screen-xl">
        <h2 class="text-3xl font-semibold text-gray-700 mb-8">Key Features</h2>
        <p class="text-lg text-gray-600 mb-12">
            This Task Manager offers powerful features for both <b>admins</b> and <b>users</b>, each with distinct roles and capabilities.
        </p>

        <!-- Key Features Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Admin Features Card -->
            <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition duration-300 transform hover:scale-105">
                <div class="flex items-center justify-center mb-6">
                    <div class="w-16 h-16 bg-blue-600 text-white flex items-center justify-center rounded-full">
                        <!-- Icon for Admin Features -->
                        <svg class="w-8 h-8" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 7c1.1 0 2-.9 2-2S13.1 3 12 3 10 3.9 10 5s.9 2 2 2zm6 5c0 1.1-.9 2-2 2h-2v2H8v-2H6c-1.1 0-2-.9-2-2v-2H2v9h2v-5c0-1.1.9-2 2-2h2V9h8v2h2c1.1 0 2 .9 2 2v5h2v-9h-2v2z"/></svg>
                    </div>
                </div>
                <h3 class="text-xl font-semibold text-gray-700 mb-4">Admin Features</h3>
                <ul class="space-y-4 text-gray-600">
                    <li class="flex items-center">
                        <svg class="w-5 h-5 text-blue-600 mr-3" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/></svg>
                        <span>Admin Dashboard</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-5 h-5 text-blue-600 mr-3" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M16 3h-4V1h-4v2H3v2h14V5h-1V3zm1 4H7V7h10v2zM3 10v2h2v8h12v-8h2v-2H3z"/></svg>
                        <span>Manage All Tasks</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-5 h-5 text-blue-600 mr-3" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/></svg>
                        <span>Assign Tasks to Users</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-5 h-5 text-blue-600 mr-3" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M3 4v16h18V4H3zm16 14H5V6h14v12z"/></svg>
                        <span>Manage Users and Roles</span>
                    </li>
                </ul>
            </div>

            <!-- User Features Card -->
            <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition duration-300 transform hover:scale-105">
                <div class="flex items-center justify-center mb-6">
                    <div class="w-16 h-16 bg-green-600 text-white flex items-center justify-center rounded-full">
                        <!-- Icon for User Features -->
                        <svg class="w-8 h-8" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/></svg>
                    </div>
                </div>
                <h3 class="text-xl font-semibold text-gray-700 mb-4">User Features</h3>
                <ul class="space-y-4 text-gray-600">
                    <li class="flex items-center">
                        <svg class="w-5 h-5 text-green-600 mr-3" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/></svg>
                        <span>User Dashboard</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-5 h-5 text-green-600 mr-3" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M16 3h-4V1h-4v2H3v2h14V5h-1V3zm1 4H7V7h10v2zM3 10v2h2v8h12v-8h2v-2H3z"/></svg>
                        <span>Access Assigned Tasks</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-5 h-5 text-green-600 mr-3" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/></svg>
                        <span>Track Task Status</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-5 h-5 text-green-600 mr-3" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M3 4v16h18V4H3zm16 14H5V6h14v12z"/></svg>
                        <span>Update Task Information</span>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</section>



    <!-- Call to Action (CTA) -->
    <section class="py-16 text-center bg-blue-600 text-white">
        <h2 class="text-4xl font-semibold mb-6">Ready to Get Started?</h2>
        <p class="text-xl mb-6">Sign up and start organizing your tasks today!</p>
        <a href="register.php" class="bg-white text-blue-600 px-8 py-4 rounded-full text-xl font-semibold hover:bg-gray-200 transition duration-300 shadow-lg">Sign Up</a>
    </section>

    <!-- Include Footer -->
    <?php include('includes/footer.php'); ?>

</body>
</html>

<?php
$conn->close();  // Close the database connection
?>
