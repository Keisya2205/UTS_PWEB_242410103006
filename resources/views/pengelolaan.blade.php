@extends('layouts.app')

@section('title', 'Pengelolaan')

@section('styles')
@endsection

@section('content')
<div class="min-h-screen bg-pink-50">
    <div class="flex">

        <main class="flex-1 p-8">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold text-pink-700">Pengelolaan</h1>
                <div class="flex items-center gap-4">
                    <div class="text-sm text-pink-600">October, 2025</div>
                    <div class="w-10 h-10 rounded-full bg-pink-600 text-white flex items-center justify-center">K</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <section class="lg:col-span-2 bg-white rounded-2xl p-6 shadow-md">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-pink-700">My Task</h2>
                        <div class="text-sm text-pink-600">Showing 4 items</div>
                    </div>

                    <div class="space-y-4">
                        <div class="hidden md:flex items-center gap-12 text-sm font-semibold text-pink-600 px-4 py-2 border-b border-pink-100">
                            <div class="md:w-3/12">Name</div>
                            <div class="md:w-4/12">Task</div>
                            <div class="md:w-2/12">Deadline</div>
                            <div class="md:w-2/12">Status</div>
                        </div>

                        @php
                            $tasks = [
                                ['name' => 'Pemrograman Website', 'role' => 'Kelas A', 'task' => 'Laravel', 'deadline' => '2025-10-23', 'status' => 'Selesai'],
                                ['name' => 'Arsitektur Komputer', 'role' => 'Kelas A', 'task' => 'Marie JS', 'deadline' => '2025-10-24', 'status' => 'Selesai'],
                                ['name' => 'Pemrograman Fungsional', 'role' => 'Kelas B', 'task' => 'Rekursi', 'deadline' => '2025-10-26', 'status' => 'Belum'],
                                ['name' => 'Kecerdasan Buatan', 'role' => 'Kelas B', 'task' => 'Fuzzy', 'deadline' => '2025-10-27', 'status' => 'Belum'],
                            ];
                        @endphp

                        @foreach ($tasks as $t)
                            <div class="flex flex-col md:flex-row items-start md:items-center gap-4 p-3 rounded-lg bg-pink-50">
                                <div class="md:w-3/12 flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-white shadow flex items-center justify-center text-pink-700 font-semibold">{{ strtoupper(substr($t['name'],0,1)) }}</div>
                                    <div>
                                        <div class="font-medium text-pink-700">{{ $t['name'] }}</div>
                                        <div class="text-xs text-pink-600">{{ $t['role'] }}</div>
                                    </div>
                                </div>

                                <div class="md:w-5/12 text-pink-700">{{ $t['task'] }}</div>

                                <div class="md:w-3/12 text-pink-600">{{ $t['deadline'] }}</div>

                                <div class="md:w-3/12">
                                    @if($t['status'] === 'Selesai')
                                        <span class="px-3 py-1 rounded-full text-sm bg-green-100 text-green-700">Completed</span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-sm bg-pink-100 text-pink-700">In Process</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                <aside class="bg-white rounded-2xl p-6 shadow-md">
                    <div class="text-lg font-semibold text-pink-700 mb-4">Today's Note</div>
                    <div class="h-[480px] bg-pink-50 rounded-md p-6 flex flex-col items-center justify-center text-center">
                        <img src="https://cnc-magazine.oramiland.com/parenting/images/sticker-kwon_yuli.width-800.format-webp.webp" alt="Cute Sticker" class="w-32 h-32 object-contain mb-4">
                        <div class="text-xl font-medium text-pink-700 mb-2">Semangat yaa kesii~</div>
                        <div class="text-pink-500">{{ now()->format('l, d F Y') }}</div>
                        <div class="mt-8 px-6 py-4 bg-white rounded-lg shadow-sm">
                            <p class="text-pink-600 italic">"Every small task you complete is a step forward. You're doing great!"</p>
                        </div>
                    </div>
                </aside>
            </div>
        </main>
    </div>
</div>
@endsection

@section('scripts')

@endsection
