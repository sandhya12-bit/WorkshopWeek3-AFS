<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800 antialiased">
    <div class="min-h-screen md:flex">
        <x-navbar />

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="border-b border-gray-200 bg-white px-6 py-4">
                <p class="text-sm font-medium text-gray-500">Training Institute Management System</p>
            </header>

            <main class="flex-1 p-6">
                @if(session('success'))
                    <p class="mb-4 rounded-md bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</p>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>