<nav class="bg-gradient-to-r from-pink-100 via-pink-50 to-pink-100 shadow-md border-b border-pink-200">
    <div class="flex items-center justify-between px-4 py-3">
        <div class="text-xl font-semibold text-pink-700">
            📝 To Do List App
        </div>

        <div class="flex-1">
                <div class="ml-auto max-w-7xl mx-auto flex justify-end items-center px-4">
                <div class="flex items-center space-x-4">
                    <div class="hidden md:block text-pink-700">
                        @if (isset($username))
                            Welcome, <span class="font-bold">{{ $username }}</span>!
                        @endif
                    </div>

                    <button id="theme-toggle" type="button"
                        class="text-pink-700 hover:bg-pink-200 p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-pink-400"
                        aria-label="Toggle Dark Mode">
                        <svg id="theme-toggle-light-icon" class="w-6 h-6 hidden" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4.22 2.22a1 1 0 010 1.42l-.71.71a1 1 0 11-1.42-1.42l.71-.71a1 1 0 011.42 0zM18 9a1 1 0 110 2h-1a1 1 0 110-2h1zm-2.22 5.78a1 1 0 00-1.42 1.42l.71.71a1 1 0 001.42-1.42l-.71-.71zM10 16a1 1 0 011-1v-1a1 1 0 10-2 0v1a1 1 0 011 1zm-4.22-2.22a1 1 0 00-1.42-1.42l-.71.71a1 1 0 101.42 1.42l.71-.71zM4 11a1 1 0 110-2H3a1 1 0 110 2h1zm2.22-5.78a1 1 0 011.42-1.42l.71.71a1 1 0 11-1.42 1.42l-.71-.71zM10 5a5 5 0 100 10A5 500010z">
                            </path>
                        </svg>
                        <svg id="theme-toggle-dark-icon" class="w-6 h-6 hidden" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z">
                            </path>
                        </svg>

                    </button>

                    <form action="{{ route('logout') }}" method="POST" class="hidden sm:block">
                        @csrf
                        <button type="submit" class="ml-2 bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded-lg font-semibold">Logout</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</nav>
