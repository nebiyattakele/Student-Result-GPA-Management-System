@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-center text-blue-800 mb-10">📚 Courses Overview</h1>

    {{-- Search form --}}
    <form method="GET" action="{{ route('courses.overview') }}" class="mb-6">
        <div class="flex items-center space-x-3 justify-center">
            <input type="text" name="search" placeholder="Enter Student ID"
                   class="w-64 px-3 py-2 border border-gray-300 rounded-md shadow-sm"
                   value="{{ request('search') }}">
            <button type="submit"
        class="bg-indigo-100 text-indigo-700 text-sm px-3 py-1 rounded hover:bg-indigo-200 transition">
     Search
</button>

        </div>
    </form>

    @forelse ($students as $student)
        <div id="student-{{ $student->student_id }}"
             class="mb-8 bg-white shadow-md hover:shadow-lg rounded-xl p-6 transition-all duration-300 {{ request('search') == $student->student_id ? 'ring-2 ring-blue-500' : '' }}">
            
            {{-- Student Info --}}
            <div class="mb-4 border-b pb-3">
                <h2 class="text-xl font-semibold text-purple-700">
                    {{ $student->name }} 
                    <span class="text-sm text-gray-500">({{ $student->student_id }})</span>
                </h2>
                <p class="text-sm text-gray-600 mt-1">
                    🎓 Department: <span class="font-medium">{{ $student->department }}</span> |
                    📅 Year: {{ $student->year }} |
                    📘 Semester: {{ $student->semester }}
                </p>
            </div>

            {{-- Course Table --}}
            @if ($student->courses->count())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border border-gray-200 rounded-lg">
                        <thead class="bg-gray-100 text-gray-700 font-semibold">
                            <tr>
                                <th class="px-4 py-3 border">📖 Course Name</th>
                                <th class="px-4 py-3 border">⏱ Credit Hour</th>
                                <th class="px-4 py-3 border text-center">⚙️ Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($student->courses as $course)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 border">{{ $course->course_name }}</td>
                                    <td class="px-4 py-3 border">{{ $course->credit_hour }}</td>
                                    <td class="px-4 py-3 border text-center">
                                        <a href="{{ route('students.courses.edit', $student->id) }}"
                                           class="text-blue-600 hover:text-blue-800 font-medium mr-3 inline-flex items-center">
                                           Edit
                                        </a>

                                        <form method="POST"
                                              action="{{ route('courses.destroy', [$student->id, $course->id]) }}"
                                              class="inline-block"
                                              onsubmit="return confirm('Are you sure you want to delete this course?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-red-600 hover:text-red-800 font-medium inline-flex items-center">
                                                 Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 mt-3 italic">No courses registered yet for this student.</p>
            @endif

            {{-- Add Course Button --}}
            <div class="mt-4 text-left">
                <a href="{{ route('students.courses.create', $student->id) }}"
                   class="inline-block bg-indigo-100 text-indigo-700 text-sm px-3 py-1 rounded hover:bg-indigo-200 transition">
                    ➕ Add New Course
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
            const el = document.getElementById('student-{{ request('search') }}');
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        };
    </script>
@endif
@endsection
