@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="ml-0 p-8">
    <section class="bg-white rounded-2xl p-6 shadow-md">
        <h1 class="text-2xl font-bold text-pink-700 mb-4">Profile</h1>

        @php $username = session('username'); @endphp

        <div class="mt-10 text-center">
            <img src="{{ asset('images/foto_kesi.jpg') }}"
     alt="Foto Profil"
     class="w-40 h-40 object-cover rounded-full mx-auto shadow-md border-4 border-pink-200">
            <!-- <h3 class="text-xl font-semibold text-pink-700 mt-4">{{ $username ?? 'Guest' }}</h3> -->
        </div>

        <div class="mt-10">
            <h2 class="text-xl font-bold text-pink-700 mb-3">Data Diri</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-pink-50 border border-pink-200 rounded-lg overflow-hidden shadow-sm">
                    <tbody>
                        <tr class="border-b border-pink-200">
                            <td class="px-6 py-3 font-semibold text-pink-700 w-1/3">Nama Lengkap</td>
                            <td class="px-6 py-3 text-pink-600">Keisya Nafia Afza</td>
                        </tr>
                        <tr class="border-b border-pink-200">
                            <td class="px-6 py-3 font-semibold text-pink-700">Email</td>
                            <td class="px-6 py-3 text-pink-600">keiafza@gmail.com</td>
                        </tr>
                        <tr class="border-b border-pink-200">
                            <td class="px-6 py-3 font-semibold text-pink-700">Alamat</td>
                            <td class="px-6 py-3 text-pink-600">Banyuwangi, Jawa Timur</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-3 font-semibold text-pink-700">Tanggal Lahir</td>
                            <td class="px-6 py-3 text-pink-600">22 Desember 2005</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-10">
            <h2 class="text-xl font-bold text-pink-700 mb-3">Sosial Media</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-pink-50 border border-pink-200 rounded-lg overflow-hidden shadow-sm">
                    <thead class="bg-pink-100">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-pink-700">Platform</th>
                            <th class="px-6 py-3 text-left font-semibold text-pink-700">Username / Link</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                        <tr class="border-b border-pink-200">
                            <td class="px-6 py-3 text-pink-600">Instagram</td>
                            <td class="px-6 py-3 text-pink-600"><a href="https://www.instagram.com/keisyannaa?igsh=eDlpa28wazRpcW84/"target="_blank"class="text-pink-600 hover:text-pink-800 underline">@keisyannaa</a>
                            </td>
                        </tr>
                        <tr class="border-b border-pink-200">
                            <td class="px-6 py-3 text-pink-600">TikTok</td>
                            <td class="px-6 py-3 text-pink-600">
                            <a href="https://www.tiktok.com/@keisyanafiaaa?_t=ZS-90mksDEXNSh&_r=1"target="_blank"class="text-pink-600 hover:text-pink-800 underline">@keisyanafiaaa</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-3 text-pink-600">GitHub</td>
                            <td class="px-6 py-3 text-pink-600">
                            <a href="https://github.com/Keisya2205"target="_blank"class="text-pink-600 hover:text-pink-800 underline">github.com/keisyaa</a>
                            </td>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-10 text-center">
            <a href="{{ route('dashboard.show') }}"
            class="inline-block bg-pink-600 text-white px-6 py-3 rounded-lg hover:bg-pink-500 transition-colors shadow-md">
            ⬅ Kembali ke Dashboard
            </a>
        </div>
    </section>
</div>
@endsection
