@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-pink-90">
    <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch p-6">

        <div class="hidden md:flex flex-col items-center justify-center p-6 rounded-lg shadow-md bg-pink-90 h-full">
            <img src="{{ asset('https://i.pinimg.com/736x/7b/d8/92/7bd8925b3e56701d51f34db623b066a5.jpg') }}"
                alt="Illustration" class="w-64 mb-4">
            <h3 class="text-lg font-extrabold text-pink-700 mb-2">Welcome back!</h3>
            <p class="text-pink-600 text-center">
                Masuk untuk melanjutkan ke To Do List Keisya yang comelll✨
            </p>
        </div>

        <div class="bg-pink 50 rounded-lg shadow-md p-6 flex flex-col justify-center h-full">
            <h2 class="text-2xl font-bold text-center text-pink-700 mb-4">Login</h2>

            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-700 border border-red-300 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="username" class="block text-sm font-medium text-pink-700 mb-1">Username</label>
                    <input type="text" id="username" name="username" required
                        class="w-full px-4 py-3 border border-pink-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-300 shadow-sm">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-pink-700 mb-1">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-3 border border-pink-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-300 shadow-sm">
                </div>

                <div class="flex items-center justify-between text-sm text-pink-600">
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="remember" class="form-checkbox text-pink-600">
                        <span>Remember me</span>
                    </label>
                </div>

                <div>
                    <button type="submit"
                        class="w-full bg-pink-600 text-white py-5 rounded-lg hover:bg-pink-500 transition-colors font-semibold">
                        Login
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
