<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-5xl flex-col items-center gap-3 px-4 py-4 md:flex-row md:justify-between md:px-6 lg:px-8">
        <a href="{{ url('/') }}" class="text-lg font-semibold tracking-tight text-white hover:text-gray-200">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center justify-center gap-2">
            @auth
                <a
                    href="{{ route('courses.index') }}"
                    class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                >
                    Courses
                </a>
                <a
                    href="{{ route('students.index') }}"
                    class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                >
                    Students
                </a>

                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button
                        type="submit"
                        class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium text-gray-300 transition hover:bg-gray-800 hover:text-white"
                    >
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a
                    href="{{ route('register') }}"
                    class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('register') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                >
                    Register
                </a>
                <a
                    href="{{ route('login') }}"
                    class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                >
                    Login
                </a>
            @endguest
        </div>
    </div>
</nav>
