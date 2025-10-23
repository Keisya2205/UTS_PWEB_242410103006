@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="ml-70 p-8">
    <section class="bg-pink-100 rounded-2xl p-6 flex flex-col md:flex-row items-center justify-between shadow-md">
        <div class="text-center md:text-left">
            <h2 class="text-3xl font-bold text-pink-700 mb-2">Hi, {{ $username }} 👋</h2>
            <p class="text-gray-600 text-lg">Ready to start your day with some tasks?</p>
        </div>

        <img src="{{ asset('https://i.pinimg.com/736x/30/f4/bc/30f4bca1a4e4c764b5c841910cba768e.jpg') }}" alt="Illustration"
                class="w-50 h-40 mt-4 md:mt-0 md:ml-6">
    </section>

    <div class="mt-10">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Overview</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-yellow-100 p-9 rounded-xl shadow-sm">
                <p class="text-gray-700 font-medium">Tasks Done</p>
                <h4 class="text-2xl font-bold text-yellow-600 mt-1">83%</h4>
            </div>
            <div class="bg-purple-100 p-9 rounded-xl shadow-sm">
                <p class="text-gray-700 font-medium">In Progress</p>
                <h4 class="text-2xl font-bold text-purple-600 mt-1">77%</h4>
            </div>
            <div class="bg-pink-100 p-9 rounded-xl shadow-sm">
                <p class="text-gray-700 font-medium">Pending</p>
                <h4 class="text-2xl font-bold text-pink-600 mt-1">12</h4>
            </div>
            <div class="bg-blue-100 p-9 rounded-xl shadow-sm">
                <p class="text-gray-800 font-medium">Total Tasks</p>
                <h4 class="text-2xl font-bold text-blue-600 mt-1">126</h4>
            </div>
        </div>
    </div>
</div>
@endsection
