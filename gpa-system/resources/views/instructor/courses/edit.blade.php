@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto bg-white shadow-md rounded p-6">
    <h2 class="text-2xl font-bold mb-6 text-blue-700">Edit Courses for {{ $student->name }}</h2>

    {{-- Student Info --}}
    <div class="mb-6 grid grid-cols-2 md:grid-cols-3 gap-4 text-sm text-gray-700">
        <div><strong>Name:</strong> {{ $student->name }}</div>
        <div><strong>ID:</strong> {{ $student->student_id }}</div>
        <div><strong>Department:</strong> {{ $student->department }}</div>
        <div><strong>Year:</strong> {{ $student->year }}</div>
        <div><strong>Semester:</strong> {{ $student->semester }}</div>
    </div>

    {{-- Editable Courses Table --}}
    <form method="POST" action="{{ route('students.courses.update', $student->id) }}">
        @csrf
        @method('PUT')

        <table class="min-w-full bg-white border rounded shadow-sm mb-6">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-2 px-4 border">Course Name</th>
                    <th class="py-2 px-4 border">Credit Hour</th>
                    <th class="py-2 px-4 border">Note</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($student->courses as $course)
                <tr>
                    <td class="border px-4 py-2">
                        <input type="text" name="courses[{{ $course->id }}][course_name]"
                            value="{{ $course->course_name }}"
                            class="w-full border rounded p-2 focus:outline-none focus:ring focus:ring-blue-300">
                    </td>
                    <td class="border px-4 py-2">
                        <input type="number" name="courses[{{ $course->id }}][credit_hour]"
                            value="{{ $course->credit_hour }}"
                            class="w-full border rounded p-2 focus:outline-none focus:ring focus:ring-blue-300" min="1">
                    </td>
                    <td class="border px-4 py-2 text-gray-400 italic text-center">
                        Delete from overview page
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <button type="submit"
            class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded shadow">
            Update Courses
        </button>
    </form>
</div>
@endsection
