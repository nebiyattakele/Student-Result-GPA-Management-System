@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h2 class="text-2xl font-semibold">All Students</h2>
    
    {{-- Add New Student Button --}}
    <a href="{{ route('students.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded shadow transition duration-200">
        + Add New Student
    </a>
</div>

@if (session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<table class="min-w-full bg-white shadow rounded">
    <thead>
        <tr class="bg-gray-100 text-left">
            <th class="border px-4 py-2">Name</th>
            <th class="border px-4 py-2">Student ID</th>
            <th class="border px-4 py-2">Department</th>
            <th class="border px-4 py-2">Year</th>
            <th class="border px-4 py-2">Semester</th>
            <th class="border px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($students as $student)
        <tr class="hover:bg-gray-50">
            <td class="border px-4 py-2">{{ $student->name }}</td>
            <td class="border px-4 py-2">{{ $student->student_id }}</td>
            <td class="border px-4 py-2">{{ $student->department }}</td>
            <td class="border px-4 py-2">{{ $student->year }}</td>
            <td class="border px-4 py-2">{{ $student->semester }}</td>
            <td class="border px-4 py-2">
                <a href="{{ route('students.edit', $student->id) }}" class="text-blue-600 hover:underline">Edit</a>
                <form method="POST" action="{{ route('students.destroy', $student->id) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure?')" class="text-red-600 hover:underline ml-2">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
