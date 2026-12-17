<nav class="bg-gray-900 text-white border-b border-gray-800">
    <div class="w-full max-w-7xl mx-auto px-4 py-3.5 sm:px-6 lg:px-8 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <a href="{{ auth()->check() ? route('courses.index') : route('login') }}"
           class="text-lg font-bold tracking-tight text-white hover:text-gray-200 whitespace-nowrap">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-2 sm:gap-3">
            @auth
                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium whitespace-nowrap transition {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium whitespace-nowrap transition {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">
                    Students
                </a>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                            class="px-3 py-2 rounded-md text-sm font-medium whitespace-nowrap bg-gray-800 text-gray-200 hover:bg-gray-700 hover:text-white cursor-pointer transition">
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium whitespace-nowrap transition {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">
                    Register
                </a>
                <a href="{{ route('login') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium whitespace-nowrap transition {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">
                    Login
                </a>
            @endguest
        </div>
    </div>
</nav>