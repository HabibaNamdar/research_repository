        <aside id="sidebar" class="bg-gray-800">

            <!-- Logo/Title -->
            <div class="p-6 text-2xl font-bold border-b border-gray-700 bg-gray-900">
                <span class="text-emerald-400">KP Sci</span> Admin
            </div>

            <!-- Navigation -->
            <nav class="flex-grow p-4 space-y-2 no-scrollbar overflow-y-auto ">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center p-3 rounded-xl font-medium shadow-lg transition duration-150
          {{ request()->routeIs('dashboard') ? 'bg-emerald-600 text-white' : 'bg-gray-700 text-white hover:bg-gray-600' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 001 1h3m-6-9v9m-3-3h6">
                        </path>
                    </svg>
                    Dashboard
                </a>
                <a href="#"
                    class="flex items-center p-3 rounded-xl text-gray-300 hover:bg-gray-700 hover:text-white transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Researcher Profiles
                </a>
                <a href="#"
                    class="flex items-center p-3 rounded-xl text-gray-300 hover:bg-gray-700 hover:text-white transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M5.121 17.804A4 4 0 019 15h6a4 4 0 013.879 2.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Users Profiles
                </a>

                <a href="#"
                    class="flex items-center p-3 rounded-xl text-gray-300 hover:bg-gray-700 hover:text-white transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5 5.106 5 3 6.646 3 8.769v1.696c0 1.95 2.02 3.488 4.5 3.488 1.99 0 3.73-1.028 4.5-2.613m0-8.913c1.168.776 2.754 1.253 4.5 1.253 2.394 0 4.5-1.646 4.5-3.769V6.253m-4.5 3.488c-.77.29-1.55.518-2.33.684">
                        </path>
                    </svg>
                    Research Repository
                </a>
                <a href="#"
                    class="flex items-center p-3 rounded-xl text-gray-300 hover:bg-gray-700 hover:text-white transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 4v-4z">
                        </path>
                    </svg>
                    Collaboration Hub
                </a>
                <a href="#"
                    class="flex items-center p-3 rounded-xl text-gray-300 hover:bg-gray-700 hover:text-white transition duration-150">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    System Settings
                </a>
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-gray-700">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl transition duration-150">
                        Log Out
                    </button>
                </form>

            </div>
        </aside>
