            <header class="flex items-center justify-between p-4 bg-white border-b shadow-md sticky top-0 z-30">

                <!-- Hamburger Menu Button (for mobile) -->
                <button id="sidebar-toggle"
                    class="lg:hidden p-2 rounded-xl text-gray-600 hover:bg-gray-100 transition duration-150">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                        </path>
                    </svg>
                </button>

                <!-- Search Bar -->
                <div class="relative flex-1 max-w-lg mx-4 hidden md:block">
                    <input type="text" placeholder="Search researchers, publications, or topics..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <svg class="w-5 h-5 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>

                <!-- User Profile & Notifications -->
                <div class="flex items-center space-x-4">
                    <button class="p-2 rounded-xl text-gray-600 hover:bg-gray-100 transition duration-150 relative">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                            </path>
                        </svg>
                        <span
                            class="absolute top-0 right-0 block h-2 w-2 rounded-full ring-2 ring-white bg-red-500"></span>
                    </button>
                    <div class="flex items-center space-x-2 cursor-pointer">
                        <img class="w-10 h-10 rounded-full object-cover"
                            src="https://placehold.co/40x40/10b981/ffffff?text=AD" alt="Admin Profile">
                        <div class="hidden sm:block">
                            <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500">Super User</p>
                        </div>
                    </div>
                </div>
            </header>
