<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Student Result & GPA Management System</title>

        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-gradient-to-br from-gray-100 via-white to-gray-200 min-h-screen flex items-center justify-center">
        <div class="max-w-3xl mx-auto text-center bg-white p-10 rounded-xl shadow-lg border">
            {{-- Title --}}
            <h1 class="text-4xl font-extrabold text-gray-800 mb-4">
                🎓 Student Result & GPA Management System
            </h1>
            <p class="text-gray-600 text-lg mb-8">
                Manage students' grades and calculate GPA easily.
            </p>

            {{-- Buttons --}}
            <div class="flex justify-center space-x-6">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition font-semibold">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700 transition font-semibold">
                            Login
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700 transition font-semibold">
                                Register
                            </a>
                        @endif
                    @endauth
                @endif
            </div>

            {{-- Optional footer --}}
            <p class="text-xs text-gray-400 mt-10">© {{ now()->year }} GPA System. All rights reserved.</p>
        </div>
    </body>
</html>
