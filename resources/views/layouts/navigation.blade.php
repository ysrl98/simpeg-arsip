<header class="bg-white shadow-sm z-10">
    <div class="flex items-center justify-between px-6 py-3">
        
        <div class="flex items-center gap-4">
            <button @click="sidebarOpen = true" class="text-gray-500 focus:outline-none lg:hidden">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 6H20M4 12H20M4 18H11" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            
            <h2 class="text-xl font-semibold text-gray-800 hidden sm:block">
                @yield('title', 'Dashboard')
            </h2>
        </div>

        <div class="flex items-center">
            <div x-data="{ dropdownOpen: false }" class="relative">
                <button @click="dropdownOpen = !dropdownOpen" class="relative block h-10 w-10 rounded-full overflow-hidden shadow border-2 border-kejaksaan-gold focus:outline-none">
                    <img class="h-full w-full object-cover" src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=156f35&color=fff" alt="User Avatar">
                </button>

                <div x-show="dropdownOpen" @click="dropdownOpen = false" class="fixed inset-0 h-full w-full z-10"></div>

                <div x-show="dropdownOpen" 
                    class="absolute right-0 mt-2 w-48 bg-white rounded-md overflow-hidden shadow-xl z-[999] border border-gray-100"
                    style="display: none;">

                    <div class="px-4 py-2 bg-kejaksaan-primary text-white">
                        <p class="text-sm font-bold">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-200">{{ Auth::user()->nip }}</p>
                    </div>

                    <a href="{{ route('profile.edit') }}" 
                    class="block w-full px-4 py-2 text-sm text-gray-700 hover:bg-green-50 transition-colors relative z-50">
                        Profil Saya
                    </a>

                    <div class="border-t border-gray-100"></div>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" 
                        class="block w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                            Keluar
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>