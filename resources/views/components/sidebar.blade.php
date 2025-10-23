<aside class="w-64 h-screen bg-gradient-to-b from-pink-50 to-pink-100 shadow-lg fixed top-0 left-0 flex flex-col justify-between border-r border-pink-200">
    <div>
        <div class="p-5 border-b border-pink-200 text-center">
            <h2 class="text-xl font-extrabold text-pink-700">📝 To Do List Keisya</h2>
            <!-- <p class="text-sm text-pink-600 mt-1">Hai, {{ session('username') }}</p> -->
        </div>

        <nav class="mt-6 flex flex-col space-y-2 px-2">
            <a href="{{ route('dashboard.show') }}" class="px-4 py-3 rounded-lg hover:bg-pink-200 text-pink-700 font-medium">📊 Dashboard</a>
            <a href="{{ route('pengelolaan') }}" class="px-4 py-3 rounded-lg hover:bg-pink-200 text-pink-700 font-medium">📝 Pengelolaan</a>
            <a href="{{ route('profile') }}" class="px-4 py-3 rounded-lg hover:bg-pink-200 text-pink-700 font-medium">👤 Profile</a>
        </nav>
    </div>

    {{-- <div class="p-4 border-t border-pink-200 text-center text-sm text-pink-600">
        &copy; 2025 Keisya
    </div> --}}
</aside>
