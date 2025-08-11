@extends('layouts.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Add Courses for {{ $student->name }}</h1>

<form action="{{ url('students/' . $student->id . '/courses') }}" method="POST" class="space-y-4">
    @csrf

    @for($i = 0; $i < 5; $i++) <!-- You can allow N number of courses -->
    <div class="border p-4 rounded">
        <input name="courses[{{ $i }}][course_name]" placeholder="Course Name" class="w-full border p-2 rounded mb-2">
        <input name="courses[{{ $i }}][credit_hour]" type="number" placeholder="Credit Hour" class="w-full border p-2 rounded">
    </div>
    @endfor

    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Add Courses</button>
</form>
@endsection
