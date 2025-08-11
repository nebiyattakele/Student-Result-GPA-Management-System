@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white shadow-lg rounded-lg p-8">
    <h1 class="text-2xl font-bold text-center text-blue-700 mb-6">
        Add Result for {{ $student->name }}
    </h1>

    <p class="text-center text-gray-700 mb-4">
        Course: <span class="font-semibold">{{ $course->course_name }}</span>
        <span class="text-sm text-gray-500">({{ $course->credit_hour }} credit hours)</span>
    </p>

    <form method="POST" action="{{ route('results.store', [$student->id, $course->id]) }}">
        @csrf

        <div class="mb-6">
            <label for="score" class="block text-gray-700 font-semibold mb-2">Score (0 - 100)</label>
            <input 
                type="number" 
                name="score" 
                id="score" 
                min="0" 
                max="100" 
                required
                class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
            @error('score')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="text-center">
            <button 
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg transition duration-200"
            >
                Save Result
            </button>
        </div>
    </form>
</div>
@endsection
