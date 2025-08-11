@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-center text-gray-800 mb-10">📝 Edit Student Scores</h1>

    {{--  Search Form --}}
    <form method="GET" action="{{ route('results.editAll') }}" class="mb-6 flex justify-center">
        <input type="text" name="search" placeholder="Enter Student ID"
               class="w-64 px-3 py-2 border border-gray-300 rounded-md shadow-sm"
               value="{{ request('search') }}">
        <button type="submit"
                class="ml-3 bg-indigo-100 text-indigo-700 text-sm px-3 py-1 rounded hover:bg-indigo-200 transition">
            Search
        </button>
    </form>

    @forelse ($students as $student)
        <div id="student-{{ $student->student_id }}"
             class="mb-8 bg-white border border-gray-200 shadow-sm hover:shadow-md rounded-lg p-6 transition-all duration-300
             {{ request('search') == $student->student_id ? 'ring-2 ring-indigo-500' : '' }}">
             
            {{-- Student Header --}}
            <div class="mb-4 border-b pb-2">
                <h2 class="text-xl font-semibold text-gray-800">
                    {{ $student->name }} 
                    <span class="text-sm text-gray-500">({{ $student->student_id }})</span>
                </h2>
                <p class="text-sm text-gray-600 mt-1">
                    Department: <span class="font-medium">{{ $student->department }}</span> |
                    Year: {{ $student->year }} |
                    Semester: {{ $student->semester }}
                </p>
            </div>

            {{-- Courses Table --}}
            @if ($student->courses->count())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm border border-gray-200 rounded">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-4 py-3 border">Course</th>
                                <th class="px-4 py-3 border">Credit Hour</th>
                                <th class="px-4 py-3 border text-center">Score</th>
                                <th class="px-4 py-3 border text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($student->courses as $course)
                                @php $result = $course->result; @endphp
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 border">{{ $course->course_name }}</td>
                                    <td class="px-4 py-3 border">{{ $course->credit_hour }}</td>
                                    <td class="px-4 py-3 border text-center">
                                        @if ($result)
                                            <span class="text-gray-700 font-medium">{{ $result->score }}</span>
                                        @else
                                            <span class="text-gray-400 italic">No Grade</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 border text-center">
                                        @if ($result)
                                            <a href="{{ route('results.edit', [$student->id, $course->id]) }}"
                                               class="text-indigo-600 hover:text-indigo-800 font-medium transition">
                                                Edit
                                            </a>
                                        @else
                                            <a href="{{ route('results.create', [$student->id, $course->id]) }}"
                                               class="text-green-600 hover:text-green-800 font-medium transition">
                                                Add
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-sm text-gray-500 italic mt-2">No courses registered.</p>
            @endif

            {{-- View Grades Button --}}
            <div class="mt-4 text-left">
                <a href="{{ route('results.show', $student->id) }}"
                   class="inline-block bg-indigo-100 text-indigo-700 text-sm px-3 py-1 rounded hover:bg-indigo-200 transition">
                    📄 View Grades
                </a>
            </div>
        </div>
    @empty
        <p class="text-center text-gray-500 italic">No students found.</p>
    @endforelse
</div>

{{-- Auto-scroll to searched student --}}
@if(request('search'))
    <script>
        window.onload = function () {
            const target = document.getElementById('student-{{ request('search') }}');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        };
    </script>
@endif
@endsection
