<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>@yield('title') | To Do List Keisya</title>
</head>
<body class="min-h-screen bg-pink-50">

    <main class="min-h-screen flex items-center justify-center px-6">
        <div class="w-full max-w-4xl">
            @yield('content')
        </div>
    </main>

</body>
</html>
