<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'pink-50': '#fff5f7',
                        'pink-100': '#ffe4ec',
                        'pink-200': '#ffbfd6',
                        'pink-500': '#ff6fa8',
                        'pink-600': '#ff4f8a'
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <title>@yield('title') | To Do List Keisya</title>
</head>
<body class="bg-gray-100 flex">

    <div class="w-full fixed top-0 left-0 z-30">
        @include('components.navbar')
    </div>

    @include('components.sidebar')

    <div class="flex-1 ml-64 mt-16 flex flex-col min-h-screen">

        <main class="flex-grow p-6 container mx-auto px-6">
            @yield('content')
        </main>

        @include('components.footer')
    </div>

    @stack('scripts')

</body>
</html>
