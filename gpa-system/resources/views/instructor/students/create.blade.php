@extends('layouts.app')

@section('content')
<h1 class="text-xl font-bold mb-6 text-gray-800">Add New Student</h1>

<form action="{{ route('students.store') }}" method="POST" class="space-y-5 max-w-md mx-auto">
    @csrf

    <input name="name" type="text" class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Full Name" value="{{ old('name') }}" required>
    @error('name')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror

    <input name="email" type="email" class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Email" value="{{ old('email') }}" required>
    @error('email')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror

    <input name="student_id" type="text" class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Student ID" value="{{ old('student_id') }}" required>
    @error('student_id')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror

    <input name="department" type="text" class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Department" value="{{ old('department') }}" required>
    @error('department')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror

    <input name="year" type="text" class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Year (e.g. 2nd Year)" value="{{ old('year') }}" required>
    @error('year')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror

    <input name="semester" type="text" class="w-full border border-gray-300 p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Semester (e.g. 1st Semester)" value="{{ old('semester') }}" required>
    @error('semester')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror

    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded transition duration-300">
        Save Student
    </button>
</form>
@endsection
