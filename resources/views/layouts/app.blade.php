<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'E-Learning' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Vite CSS/JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="antialiased bg-gray-100">

    {{-- Navigation --}}
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                {{-- Logo --}}
                <div class="flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <span class="text-lg font-bold text-gray-900">E-Learning</span>
                    </a>
                </div>

                {{-- Navigation Links --}}
                <div class="hidden sm:flex sm:items-center sm:gap-6">
                    <a href="{{ route('dashboard') }}"
                        class="text-sm font-medium {{ request()->routeIs('dashboard*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('classrooms.index') }}"
                        class="text-sm font-medium {{ request()->routeIs('classrooms*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                        Kelas
                    </a>
                    @if (Auth::user()->isStudent())
                        <a href="{{ route('student.browse') }}"
                            class="text-sm font-medium {{ request()->routeIs('student*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                            Cari Kelas
                        </a>
                    @endif
                    <a href="{{ route('activities.index') }}"
                        class="text-sm font-medium {{ request()->routeIs('activities*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                        Aktivitas
                    </a>
                </div>

                {{-- User Menu --}}
                <div class="flex items-center gap-4">
                    <div class="text-sm text-gray-600">
                        {{ Auth::user()->name }}
                        <span class="px-2 py-1 text-xs bg-gray-100 rounded-full ml-1">
                            {{ ucfirst(Auth::user()->role) }}
                        </span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 hover:text-red-800">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    {{-- Mobile Navigation --}}
    <div class="sm:hidden bg-white border-t px-4 py-2 flex gap-4 overflow-x-auto">
        <a href="{{ route('dashboard') }}"
            class="text-sm whitespace-nowrap {{ request()->routeIs('dashboard*') ? 'text-indigo-600 font-medium' : 'text-gray-600' }}">
            Dashboard
        </a>
        <a href="{{ route('classrooms.index') }}"
            class="text-sm whitespace-nowrap {{ request()->routeIs('classrooms*') ? 'text-indigo-600 font-medium' : 'text-gray-600' }}">
            Kelas
        </a>
        @if (Auth::user()->isStudent())
            <a href="{{ route('student.browse') }}"
                class="text-sm whitespace-nowrap {{ request()->routeIs('student*') ? 'text-indigo-600 font-medium' : 'text-gray-600' }}">
                Cari Kelas
            </a>
        @endif
        <a href="{{ route('activities.index') }}"
            class="text-sm whitespace-nowrap {{ request()->routeIs('activities*') ? 'text-indigo-600 font-medium' : 'text-gray-600' }}">
            Aktivitas
        </a>
    </div>

    {{-- Page Header --}}
    @isset($header)
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
    @endisset

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                {{ session('error') }}
            </div>
        </div>
    @endif

    {{-- Page Content --}}
    <main>
        @hasSection('content')
            @yield('content')
        @else
            {{ $slot ?? '' }}
        @endif
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-gray-200 mt-12 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} E-Learning - Sistem Pembelajaran Online
        </div>
    </footer>

</body>

</html>
