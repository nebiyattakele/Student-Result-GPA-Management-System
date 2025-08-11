@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">SGPA Report for {{ $student->name }}</h1>

{{--  Student Info --}}
<div class="bg-white shadow-md rounded p-6 mb-6">
    <h2 class="text-xl font-semibold mb-4">Student Information</h2>
    <div class="grid grid-cols-2 gap-4">
        <div><strong>Name:</strong> {{ $student->name }}</div>
        <div><strong>Email:</strong> {{ $student->email }}</div>
        <div><strong>Student ID:</strong> {{ $student->student_id }}</div>
        <div><strong>Department:</strong> {{ $student->department }}</div>
        <div><strong>Year:</strong> {{ $student->year }}</div>
        <div><strong>Semester:</strong> {{ $student->semester }}</div>
    </div>
</div>

{{--  Course Grades Table --}}
<div class="bg-white shadow-md rounded p-6">
    <h2 class="text-xl font-semibold mb-4">Course Results</h2>

    <table class="min-w-full bg-white border rounded">
        <thead class="bg-gray-100">
            <tr>
                <th class="py-2 px-4 border">Course</th>
                <th class="py-2 px-4 border">Credit Hour</th>
                <th class="py-2 px-4 border">Score</th>
                <th class="py-2 px-4 border">Letter Grade</th>
                <th class="py-2 px-4 border">Grade Point</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($student->courses as $course)
                <tr>
                    <td class="py-2 px-4 border">{{ $course->course_name }}</td>
                    <td class="py-2 px-4 border">{{ $course->credit_hour }}</td>
                    <td class="py-2 px-4 border">{{ $course->result->score ?? 'No Grade' }}</td>
                    <td class="py-2 px-4 border">{{ $course->result->letter_grade ?? 'No Grade' }}</td>
                    <td class="py-2 px-4 border">{{ $course->result->grade_point ?? 'No Grade' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="text-lg font-semibold mt-6">SGPA: {{ $gpa }}</p>
</div>
@endsection
