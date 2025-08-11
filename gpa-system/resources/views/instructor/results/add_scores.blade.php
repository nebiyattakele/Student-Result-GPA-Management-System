@extends('layouts.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Enter Scores for {{ $student->name }}</h1>

<form action="{{ url('students/' . $student->id . '/results') }}" method="POST" class="space-y-4">
    @csrf
    @foreach ($student->courses as $course)
    <div class="border p-4 rounded">
        <label class="block font-medium">{{ $course->course_name }} ({{ $course->credit_hour }} credit hour)</label>
        <input name="scores[{{ $course->id }}]" type="number" min="0" max="100" class="w-full border p-2 rounded" required>
    </div>
    @endforeach

    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Submit Scores</button>
</form>
@endsection
