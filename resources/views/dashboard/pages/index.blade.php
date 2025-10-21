{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KP Science & Tech Admin Dashboard</title>
    <!-- Load Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom styles and Inter font setup */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        
        :root {
            --primary-color: #10b981; /* Emerald 500 */
            --secondary-color: #f3f4f6; /* Gray 100 */
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }

        .sidebar {
            transition: transform 0.3s ease-in-out;
        }

        /* Hide scrollbar for layout elements that might overflow on smaller screens */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
</head>
<body class="bg-gray-100">

    <!-- Dashboard Container -->
    <div id="dashboard-container" class="flex min-h-screen">

        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar fixed z-40 lg:relative lg:translate-x-0 w-64 bg-gray-800 text-white flex flex-col transform -translate-x-full h-screen shadow-2xl">
            
            <!-- Logo/Title -->
            <div class="p-6 text-2xl font-bold border-b border-gray-700 bg-gray-900">
                <span class="text-emerald-400">KP Sci</span> Admin
            </div>

            <!-- Navigation -->
            <nav class="flex-grow p-4 space-y-2 no-scrollbar overflow-y-auto">
                <a href="#" class="flex items-center p-3 rounded-xl bg-gray-700 text-white font-medium shadow-lg transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 001 1h3m-6-9v9m-3-3h6"></path></svg>
                    Dashboard
                </a>
                <a href="#" class="flex items-center p-3 rounded-xl text-gray-300 hover:bg-gray-700 hover:text-white transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Researcher Profiles
                </a>
                <a href="#" class="flex items-center p-3 rounded-xl text-gray-300 hover:bg-gray-700 hover:text-white transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5 5.106 5 3 6.646 3 8.769v1.696c0 1.95 2.02 3.488 4.5 3.488 1.99 0 3.73-1.028 4.5-2.613m0-8.913c1.168.776 2.754 1.253 4.5 1.253 2.394 0 4.5-1.646 4.5-3.769V6.253m-4.5 3.488c-.77.29-1.55.518-2.33.684"></path></svg>
                    Research Repository
                </a>
                <a href="#" class="flex items-center p-3 rounded-xl text-gray-300 hover:bg-gray-700 hover:text-white transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 4v-4z"></path></svg>
                    Collaboration Hub
                </a>
                <a href="#" class="flex items-center p-3 rounded-xl text-gray-300 hover:bg-gray-700 hover:text-white transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    System Settings
                </a>
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-gray-700">
                <button class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 rounded-xl transition duration-150">
                    Log Out
                </button>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main id="main-content" class="flex-1 overflow-x-hidden overflow-y-auto">
            
            <!-- Header/Top Nav -->
            <header class="flex items-center justify-between p-4 bg-white border-b shadow-md sticky top-0 z-30">
                
                <!-- Hamburger Menu Button (for mobile) -->
                <button id="sidebar-toggle" class="lg:hidden p-2 rounded-xl text-gray-600 hover:bg-gray-100 transition duration-150">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>

                <!-- Search Bar -->
                <div class="relative flex-1 max-w-lg mx-4 hidden md:block">
                    <input type="text" placeholder="Search researchers, publications, or topics..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <svg class="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>

                <!-- User Profile & Notifications -->
                <div class="flex items-center space-x-4">
                    <button class="p-2 rounded-xl text-gray-600 hover:bg-gray-100 transition duration-150 relative">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        <span class="absolute top-0 right-0 block h-2 w-2 rounded-full ring-2 ring-white bg-red-500"></span>
                    </button>
                    <div class="flex items-center space-x-2 cursor-pointer">
                        <img class="w-10 h-10 rounded-full object-cover" src="https://placehold.co/40x40/10b981/ffffff?text=AD" alt="Admin Profile">
                        <div class="hidden sm:block">
                            <p class="text-sm font-semibold text-gray-800">KP Directorate Admin</p>
                            <p class="text-xs text-gray-500">Super User</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Dashboard Content -->
            <div class="p-4 md:p-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-6">KP Science & Tech Overview</h1>

                <!-- 1. Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

                    <!-- Total Researchers -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg border-t-4 border-emerald-500">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-emerald-100 text-emerald-600 mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20h2v-2a3 3 0 00-3-3H8a3 3 0 00-3 3v2h2m2-4h8m-4-8a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Total Researchers</p>
                                <p class="text-3xl font-bold text-gray-900">1,245</p>
                            </div>
                        </div>
                    </div>

                    <!-- Total Publications -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg border-t-4 border-indigo-500">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-indigo-100 text-indigo-600 mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Total Publications</p>
                                <p class="text-3xl font-bold text-gray-900">4,892</p>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Approvals -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg border-t-4 border-yellow-500">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Pending Approvals</p>
                                <p class="text-3xl font-bold text-gray-900">18</p>
                            </div>
                        </div>
                    </div>

                    <!-- Collaboration Requests -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg border-t-4 border-red-500">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Collaboration Requests</p>
                                <p class="text-3xl font-bold text-gray-900">5</p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- 2. Recent Activity & Quick Actions -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <!-- Recent Activity Table (2/3 width on large screens) -->
                    <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-lg">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Recent System Activity</h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User/Item</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">New Research Added</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">"Water Management in KP"</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending Review</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">5 min ago</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Profile Verified</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Dr. Amin Khan</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2 hours ago</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Collaboration Request</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Topic: AI in Agriculture</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Urgent</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Yesterday</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Quick Actions (1/3 width on large screens) -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Quick Actions</h2>
                        <div class="space-y-4">
                            <button class="w-full flex items-center justify-start p-3 bg-emerald-500 hover:bg-emerald-600 text-white font-medium rounded-xl shadow-md transition duration-150">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                Approve New Submissions (5)
                            </button>
                            <button class="w-full flex items-center justify-start p-3 bg-indigo-500 hover:bg-indigo-600 text-white font-medium rounded-xl shadow-md transition duration-150">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                                Add New Researcher
                            </button>
                            <button class="w-full flex items-center justify-start p-3 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium rounded-xl shadow-md transition duration-150">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                Edit System Categories
                            </button>
                        </div>
                    </div>

                </div>

                <!-- 3. Collaboration Overview Card (Example of a chart placeholder) -->
                <div class="mt-8 bg-white p-6 rounded-2xl shadow-lg">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Research Topic Distribution (KP Focus)</h2>
                    <div class="h-64 flex items-center justify-center text-gray-400 border border-dashed border-gray-300 rounded-xl">
                        [Placeholder for D3.js or Chart.js Visualization] - e.g., Pie chart showing research areas.
                    </div>
                </div>


            </div>
        </main>
        
        <!-- Mobile Sidebar Overlay -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black opacity-0 lg:hidden pointer-events-none transition-opacity duration-300 z-30" onclick="toggleSidebar()"></div>
    </div>

    <!-- JavaScript for Sidebar Toggle (Mobile Responsiveness) -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const toggleButton = document.getElementById('sidebar-toggle');
        const mainContent = document.getElementById('main-content');

        function toggleSidebar() {
            const isHidden = sidebar.classList.contains('-translate-x-full');
            
            if (isHidden) {
                // Show sidebar
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('pointer-events-none', 'opacity-0');
                overlay.classList.add('opacity-50');
            } else {
                // Hide sidebar
                sidebar.classList.add('-translate-x-full');
                overlay.classList.remove('opacity-50');
                overlay.classList.add('pointer-events-none', 'opacity-0');
            }
        }

        toggleButton.addEventListener('click', toggleSidebar);
    </script>
</body>
</html> --}}




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KP Science & Tech Admin Dashboard</title>
    <!-- Load Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Load D3.js for Visualization -->
    <script src="https://d3js.org/d3.v7.min.js"></script>
    <style>
        /* Custom styles and Inter font setup */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        
        :root {
            --primary-color: #10b981; /* Emerald 500 */
            --secondary-color: #f3f4f6; /* Gray 100 */
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }

        .sidebar {
            transition: transform 0.3s ease-in-out;
        }

        /* Hide scrollbar for layout elements that might overflow on smaller screens */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }

        /* D3 Tooltip style */
        .tooltip {
            position: absolute;
            text-align: center;
            padding: 8px;
            font: 12px sans-serif;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid #ccc;
            border-radius: 8px;
            pointer-events: none;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            color: #1f2937;
            z-index: 100;
        }
    </style>
</head>
<body class="bg-gray-100">

    <!-- Dashboard Container -->
    <div id="dashboard-container" class="flex min-h-screen">

        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar fixed z-40 lg:relative lg:translate-x-0 w-64 bg-gray-800 text-white flex flex-col transform -translate-x-full h-screen shadow-2xl">
            
            <!-- Logo/Title -->
            <div class="p-6 text-2xl font-bold border-b border-gray-700 bg-gray-900">
                <span class="text-emerald-400">KP Sci</span> Admin
            </div>

            <!-- Navigation -->
            <nav class="flex-grow p-4 space-y-2 no-scrollbar overflow-y-auto">
                <a href="#" class="flex items-center p-3 rounded-xl bg-gray-700 text-white font-medium shadow-lg transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 001 1h3m-6-9v9m-3-3h6"></path></svg>
                    Dashboard
                </a>
                <a href="#" class="flex items-center p-3 rounded-xl text-gray-300 hover:bg-gray-700 hover:text-white transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Researcher Profiles
                </a>
                <a href="#" class="flex items-center p-3 rounded-xl text-gray-300 hover:bg-gray-700 hover:text-white transition duration-150">
             <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A4 4 0 019 15h6a4 4 0 013.879 2.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
             Users Profiles
            </a>

                <a href="#" class="flex items-center p-3 rounded-xl text-gray-300 hover:bg-gray-700 hover:text-white transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5 5.106 5 3 6.646 3 8.769v1.696c0 1.95 2.02 3.488 4.5 3.488 1.99 0 3.73-1.028 4.5-2.613m0-8.913c1.168.776 2.754 1.253 4.5 1.253 2.394 0 4.5-1.646 4.5-3.769V6.253m-4.5 3.488c-.77.29-1.55.518-2.33.684"></path></svg>
                    Research Repository
                </a>
                <a href="#" class="flex items-center p-3 rounded-xl text-gray-300 hover:bg-gray-700 hover:text-white transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 4v-4z"></path></svg>
                    Collaboration Hub
                </a>
                <a href="#" class="flex items-center p-3 rounded-xl text-gray-300 hover:bg-gray-700 hover:text-white transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    System Settings
                </a>
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-gray-700">
                <button class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 rounded-xl transition duration-150">
                    Log Out
                </button>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main id="main-content" class="flex-1 overflow-x-hidden overflow-y-auto">
            
            <!-- Header/Top Nav -->
            <header class="flex items-center justify-between p-4 bg-white border-b shadow-md sticky top-0 z-30">
                
                <!-- Hamburger Menu Button (for mobile) -->
                <button id="sidebar-toggle" class="lg:hidden p-2 rounded-xl text-gray-600 hover:bg-gray-100 transition duration-150">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>

                <!-- Search Bar -->
                <div class="relative flex-1 max-w-lg mx-4 hidden md:block">
                    <input type="text" placeholder="Search researchers, publications, or topics..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <svg class="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>

                <!-- User Profile & Notifications -->
                <div class="flex items-center space-x-4">
                    <button class="p-2 rounded-xl text-gray-600 hover:bg-gray-100 transition duration-150 relative">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        <span class="absolute top-0 right-0 block h-2 w-2 rounded-full ring-2 ring-white bg-red-500"></span>
                    </button>
                    <div class="flex items-center space-x-2 cursor-pointer">
                        <img class="w-10 h-10 rounded-full object-cover" src="https://placehold.co/40x40/10b981/ffffff?text=AD" alt="Admin Profile">
                        <div class="hidden sm:block">
                            <p class="text-sm font-semibold text-gray-800">KP Directorate Admin</p>
                            <p class="text-xs text-gray-500">Super User</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Dashboard Content -->
            <div class="p-4 md:p-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-6">KP Science & Tech Overview</h1>

                <!-- 1. Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

                    <!-- Total Researchers -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg border-t-4 border-emerald-500">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-emerald-100 text-emerald-600 mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20h2v-2a3 3 0 00-3-3H8a3 3 0 00-3 3v2h2m2-4h8m-4-8a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Total Researchers</p>
                                <p class="text-3xl font-bold text-gray-900">1,245</p>
                            </div>
                        </div>
                    </div>

                    <!-- Total Publications -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg border-t-4 border-indigo-500">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-indigo-100 text-indigo-600 mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Total Publications</p>
                                <p class="text-3xl font-bold text-gray-900">4,892</p>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Approvals -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg border-t-4 border-yellow-500">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Pending Approvals</p>
                                <p class="text-3xl font-bold text-gray-900">18</p>
                            </div>
                        </div>
                    </div>

                    <!-- Collaboration Requests -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg border-t-4 border-red-500">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Collaboration Requests</p>
                                <p class="text-3xl font-bold text-gray-900">5</p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- 2. Recent Activity & Quick Actions -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <!-- Recent Activity Table (2/3 width on large screens) -->
                    <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-lg">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Recent System Activity</h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User/Item</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">New Research Added</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">"Water Management in KP"</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending Review</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">5 min ago</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Profile Verified</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Dr. Amin Khan</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2 hours ago</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Collaboration Request</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Topic: AI in Agriculture</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Urgent</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Yesterday</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Quick Actions (1/3 width on large screens) -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Quick Actions</h2>
                        <div class="space-y-4">
                            <button class="w-full flex items-center justify-start p-3 bg-emerald-500 hover:bg-emerald-600 text-white font-medium rounded-xl shadow-md transition duration-150">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                Approve New Submissions (5)
                            </button>
                            <button class="w-full flex items-center justify-start p-3 bg-indigo-500 hover:bg-indigo-600 text-white font-medium rounded-xl shadow-md transition duration-150">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                                Add New Researcher
                            </button>
                            <button class="w-full flex items-center justify-start p-3 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium rounded-xl shadow-md transition duration-150">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                Edit System Categories
                            </button>
                        </div>
                    </div>

                </div>

                <!-- 3. Collaboration Overview Card (D3 Pie Chart) -->
                <div class="mt-8 bg-white p-6 rounded-2xl shadow-lg">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Research Topic Distribution (KP Focus)</h2>
                    <div id="chart-container" class="flex flex-col md:flex-row items-center justify-center p-4 h-96">
                        <!-- D3 Chart will be rendered here -->
                    </div>
                </div>


            </div>
        </main>
        
        <!-- Mobile Sidebar Overlay -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black opacity-0 lg:hidden pointer-events-none transition-opacity duration-300 z-30" onclick="toggleSidebar()"></div>
    </div>

    <!-- JavaScript for Sidebar Toggle (Mobile Responsiveness) -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const toggleButton = document.getElementById('sidebar-toggle');

        function toggleSidebar() {
            const isHidden = sidebar.classList.contains('-translate-x-full');
            
            if (isHidden) {
                // Show sidebar
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('pointer-events-none', 'opacity-0');
                overlay.classList.add('opacity-50');
            } else {
                // Hide sidebar
                sidebar.classList.add('-translate-x-full');
                overlay.classList.remove('opacity-50');
                overlay.classList.add('pointer-events-none', 'opacity-0');
            }
        }

        toggleButton.addEventListener('click', toggleSidebar);

        // --- D3.js Pie Chart Logic ---

        function renderPieChart() {
            const topicData = [
                { topic: 'Environmental Sciences', value: 350, color: '#34d399' }, // Emerald
                { topic: 'Information Technology', value: 250, color: '#6366f1' }, // Indigo
                { topic: 'Agricultural Research', value: 150, color: '#facc15' }, // Yellow
                { topic: 'Health & Medicine', value: 100, color: '#ef4444' }, // Red
                { topic: 'Engineering & Infra', value: 120, color: '#06b6d4' }, // Cyan
                { topic: 'Social Sciences', value: 80, color: '#a855f7' } // Violet
            ];

            const container = document.getElementById('chart-container');
            // Clear existing chart before rendering
            d3.select(container).html(''); 
            
            // Get responsive dimensions
            const containerWidth = container.clientWidth;
            const containerHeight = container.clientHeight;
            
            // Chart dimensions
            const margin = { top: 10, right: 10, bottom: 10, left: 10 };
            const chartWidth = Math.min(containerWidth * 0.5, 400) - margin.left - margin.right; // Pie takes about half width on desktop
            const chartHeight = containerHeight - margin.top - margin.bottom;
            const radius = Math.min(chartWidth, chartHeight) / 2;

            // Setup SVG
            const svg = d3.select(container)
                .append("svg")
                    .attr("width", chartWidth + margin.left + margin.right)
                    .attr("height", chartHeight + margin.top + margin.bottom)
                .append("g")
                    .attr("transform", `translate(${chartWidth / 2 + margin.left}, ${chartHeight / 2 + margin.top})`);

            // Compute the position of each group on the pie
            const pie = d3.pie()
                .value(d => d.value);

            const data_ready = pie(topicData);

            // Arc generator
            const arc = d3.arc()
                .innerRadius(0)
                .outerRadius(radius * 0.8); // Smaller radius for better fit

            // Outer arc for labels and hover effect
            const outerArc = d3.arc()
                .innerRadius(radius * 0.9)
                .outerRadius(radius * 0.9);

            // Tooltip setup
            const tooltip = d3.select("body").append("div")
                .attr("class", "tooltip opacity-0");

            // Build the pie chart
            svg
                .selectAll('allSlices')
                .data(data_ready)
                .join('path')
                .attr('d', arc)
                .attr('fill', d => d.data.color)
                .attr("stroke", "white")
                .style("stroke-width", "2px")
                .style("opacity", 0.9)
                .on("mouseover", function (event, d) {
                    d3.select(this).style("opacity", 1).style("transform", "scale(1.05)");
                    tooltip.transition()
                        .duration(200)
                        .style("opacity", .9);
                    tooltip.html(`
                        <div class="font-bold">${d.data.topic}</div>
                        <div>Count: ${d.data.value}</div>
                        <div>Percentage: ${(d.data.value / d3.sum(topicData, d => d.value) * 100).toFixed(1)}%</div>
                    `)
                    .style("left", (event.pageX + 10) + "px")
                    .style("top", (event.pageY - 28) + "px");
                })
                .on("mouseout", function (d) {
                    d3.select(this).style("opacity", 0.9).style("transform", "scale(1.0)");
                    tooltip.transition()
                        .duration(500)
                        .style("opacity", 0);
                });

            // --- Legend ---
            
            const legendContainer = d3.select(container)
                .append("div")
                .attr("class", "flex-1 p-4");

            legendContainer.append("h3")
                .attr("class", "text-lg font-medium text-gray-700 mb-3")
                .text("Topics by Publication Count");

            const legend = legendContainer.append("ul")
                .attr("class", "space-y-3 text-sm");

            legend.selectAll("li")
                .data(topicData.sort((a, b) => b.value - a.value)) // Sort by value for better readability
                .enter()
                .append("li")
                .attr("class", "flex items-center justify-between p-2 rounded-lg bg-gray-50 hover:bg-gray-100 transition duration-150 cursor-default")
                .html(d => `
                    <div class="flex items-center">
                        <span style="background-color: ${d.color};" class="w-3 h-3 rounded-full mr-3 border border-gray-300"></span>
                        <span class="font-medium text-gray-700">${d.topic}</span>
                    </div>
                    <span class="font-bold text-gray-900">${d.value}</span>
                `);
        }

        // Run on load and whenever the window resizes
        window.onload = renderPieChart;
        window.onresize = renderPieChart;
    </script>
</body>
</html>
