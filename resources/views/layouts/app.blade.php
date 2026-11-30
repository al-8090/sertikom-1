<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'The Nice Park Rumpin') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=4">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="font-sans antialiased bg-gray-100 text-gray-800">
    <div class="min-h-screen">
        <!-- Navbar Pelanggan -->
        <nav class="bg-white border-b border-gray-200 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}" class="font-bold text-lg text-emerald-700">
                        🌿 The Nice Park Rumpin
                    </a>
                    <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:text-emerald-700">Katalog Tiket</a>
                    <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-emerald-700">Tiket Saya</a>
                </div>

                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-600 hidden sm:inline">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 hover:underline font-medium">Logout</button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white shadow-sm">
                <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>
</body>

</html>