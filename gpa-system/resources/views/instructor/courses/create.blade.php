@extends('layouts.app')

@section('content')
<h2 class="text-xl font-bold mb-4">Assign Courses to {{ $student->name }}</h2>

{{-- Add Alpine.js if not already included --}}
{{-- <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script> --}}

<div x-data="courseForm()" class="space-y-4">
    <form method="POST" action="{{ url('students/' . $student->id . '/courses') }}">
        @csrf

        <template x-for="(course, index) in courses" :key="index">
            <div class="flex gap-4 mb-2">
                <input type="text"
                    :name="`courses[${index}][course_name]`"
                    placeholder="Course Name"
                    class="w-1/2 p-2 border rounded"
                    required>

                <input type="number"
                    :name="`courses[${index}][credit_hour]`"
                    placeholder="Credit Hour"
                    class="w-1/2 p-2 border rounded"
                    required>

                <button type="button" @click="removeCourse(index)" class="text-red-600 font-bold">✖</button>
            </div>
        </template>

        <button type="button" @click="addCourse"
            class="bg-gray-500 text-white px-3 py-1 rounded hover:bg-gray-600">
            + Add Course
        </button>

        <br><br>

        <button type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Save Courses
        </button>
    </form>
</div>

{{-- Alpine JS Logic --}}
<script>
function courseForm() {
    return {
        courses: [
            { course_name: '', credit_hour: '' }
        ],
        addCourse() {
            this.courses.push({ course_name: '', credit_hour: '' });
        },
        removeCourse(index) {
            this.courses.splice(index, 1);
        }
    };
}
</script>
@endsection
