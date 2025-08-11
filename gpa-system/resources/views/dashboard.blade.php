@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-10">
    <div class="bg-gradient-to-r from-purple-700 to-blue-700 text-white p-8 rounded-xl shadow-lg">
        <h1 class="text-3xl font-bold mb-2">Welcome, Instructor! 🎓</h1>
        <p class="text-lg text-purple-100">Manage your students and view academic results with ease.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
        <!-- Total Students Card -->
        <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-md hover:shadow-lg transition duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-gray-600 text-lg">Total Registered Students</h2>
                    <p class="text-4xl font-bold text-blue-700 mt-2">{{ $totalStudents }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 20h5v-2a3 3 0 00-3-3h-4m-4 0a4 4 0 01-4-4V4m0 0a4 4 0 014-4h8a4 4 0 014 4v12a4 4 0 01-4 4h-8a4 4 0 01-4-4V4z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- View Results Button Card -->
        <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-md hover:shadow-lg transition duration-300 flex items-center justify-between">
            <div>
                <h2 class="text-gray-600 text-lg">Student Performance</h2>
                <p class="text-gray-500 text-sm mt-1">Check GPA & course-wise results</p>
                <a href="{{ route('results.index') }}"
                   class="mt-4 inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded transition duration-200">
                    View All Results
                </a>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 17v-2a4 4 0 014-4h4m-4-4h4m-2 2v4m0 4h2a2 2 0 002-2v-4a2 2 0 00-2-2h-2a4 4 0 00-4 4v2"/>
                </svg>
            </div>
        </div>
    </div>
</div>
@endsection
