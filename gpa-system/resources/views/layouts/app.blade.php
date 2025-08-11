<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>GPA System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">

    {{-- Navbar --}}
    <nav class="bg-white shadow-md px-6 py-4 flex justify-between items-center">
        <div class="flex items-center space-x-4">
            @if(Auth::user()->role === 'instructor')
                <a href="{{ route('dashboard') }}" class="text-xl font-bold text-blue-600">GPA System</a>
                <a href="{{ route('students.index') }}" class="text-gray-700 hover:text-blue-600">Students</a>
                <a href="{{ route('courses.overview') }}" class="text-gray-700 hover:text-blue-600">Courses</a>
                <a href="{{ route('results.editAll') }}" class="text-gray-700 hover:text-blue-600">Scores</a>
            @elseif(Auth::user()->role === 'student')
                <a href="{{ route('results.show', Auth::user()->student->id ?? '') }}"
                   class="text-xl font-bold text-blue-600 flex items-center space-x-1">
                    <span>My Grade</span>
                    {{-- <span class="ml-1 inline-block w-2.5 h-2.5 bg-yellow-400 rounded-full" title="Change your password"></span> --}}
                </a>
            @endif
        </div>

        {{-- Auth Dropdown --}}
        <div class="relative" x-data="{ open: false }" @mouseleave="open = false">
            @auth
                <div @mouseenter="open = true" class="inline-block">
                    <button @click="open = !open" class="focus:outline-none font-semibold text-gray-800">
                        {{ Auth::user()->name }}
                        <svg class="inline w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div
                        x-show="open"
                        x-transition
                        class="absolute right-0 mt-2 w-48 bg-white border rounded-md shadow-lg z-50"
                        @mouseenter="open = true"
                        @mouseleave="open = false"
                    >
                        <a href="{{ route('profile.edit') }}"
                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            Profile
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </nav>

    {{-- Main Content --}}
    <div class="p-6">
        @auth
            @if(Auth::user()->role === 'student' && !Auth::user()->password_changed)
                <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-4 rounded shadow-sm">
                    <p class="font-semibold">⚠️ Important:</p>
                    <p>If you have not changed your password yet, please do so for your account's security.</p>
                    <p>You can update your password in your 
                        <a href="{{ route('profile.edit') }}" class="text-blue-600 underline">Profile</a> page.
                    </p>
                </div>
            @endif
        @endauth

        @yield('content')
    </div>

</body>
</html>
