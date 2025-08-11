@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">All Students GPA Report</h1>

<table class="min-w-full bg-white shadow-md rounded">
    <thead>
        <tr class="bg-gray-100">
            <th class="py-2 px-4 border">Name</th>
            <th class="py-2 px-4 border">Student ID</th>
            <th class="py-2 px-4 border">Department</th>
            <th class="py-2 px-4 border">Year</th>
            <th class="py-2 px-4 border">Semester</th>
            <th class="py-2 px-4 border">GPA</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($students as $student)
        <tr>
            <td class="py-2 px-4 border">{{ $student->name }}</td>
            <td class="py-2 px-4 border">{{ $student->student_id }}</td>
            <td class="py-2 px-4 border">{{ $student->department }}</td>
            <td class="py-2 px-4 border">{{ $student->year }}</td>
            <td class="py-2 px-4 border">{{ $student->semester }}</td>
            <td class="py-2 px-4 border font-bold text-green-700">{{ $student->gpa }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
