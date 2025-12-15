<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PMB-YARSI')</title>
    @vite('resources/css/app.css')
</head>
<body class="font-sans antialiased bg-white text-gray-800">
    <div class="min-h-screen flex flex-col">
    <header class="bg-blue-600 shadow sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}">
                <div class="text-2xl font-semibold text-white">
                    PMB-YARSI
                </div>
            </a>
        
        @if (Route::has('login'))
            <nav class="space-x-4 relative">
                @auth
                    <div class="relative inline-block text-left">
                        <button type="button" class="inline-flex items-center px-4 py-2 bg-white text-blue-600 rounded-md hover:bg-gray-100 transition" id="menu-button" aria-expanded="true" aria-haspopup="true" onclick="document.getElementById('dropdown-menu').classList.toggle('hidden')">

                            <svg class="h-8 w-8 rounded-full mr-2 bg-gray-200 text-gray-500 p-1" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12c2.67 0 8 1.34 8 4v2H4v-2c0-2.66 5.33-4 8-4zm0-2a4 4 0 100-8 4 4 0 000 8z"/>
                            </svg>
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="ml-2 -mr-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div id="dropdown-menu" class="hidden origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50">
                            <div class="py-1">
                                <a href="{{ route('user.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    My Profile
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-md bg-white text-blue-600 hover:bg-gray-100 transition">Login</a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-md bg-white text-blue-600 hover:bg-gray-100 transition">Register</a>
                    @endif
                @endauth
            </nav>
        @endif
    </div>
</header>

<!-- js dropdown -->
<script>
    window.addEventListener('click', function(e) {
        const dropdown = document.getElementById('dropdown-menu');
        const button = document.getElementById('menu-button');
        if (!button.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });
</script>

        <main class="flex-1">
            @yield('content')
        </main>

        <footer class="bg-blue-600 py-6 mt-auto">
            <div class="max-w-7xl mx-auto px-6 text-center text-white">
                &copy; {{ date('Y') }} PMB YARSI. All rights reserved.
            </div>
        </footer>

    </div>
</body>
</html>
