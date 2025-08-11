<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class CourseController extends Controller
{
    /**
     * Show form to add courses to a student.
     */
    public function create($studentId)
    {
        $student = Student::findOrFail($studentId);
        return view('instructor.courses.create', compact('student'));
    }

    /**
     * Store the courses for a student.
     * After storing courses, redirect to enter scores for those courses.
     */
    public function store(Request $request, $studentId)
    {
        $student = Student::findOrFail($studentId);

        $courses = array_filter($request->input('courses', []), function ($course) {
            return !empty($course['course_name']) && !empty($course['credit_hour']);
        });

        foreach ($courses as $course) {
            $student->courses()->create([
                'course_name' => $course['course_name'],
                'credit_hour' => $course['credit_hour'],
            ]);
        }

        // Redirect to grade entry after course creation
        return redirect()->route('courses.overview', $studentId)
            ->with('success', 'Courses added! Now enter the scores.');
    }

    /**
     * Show form to edit existing courses for a student.
     */
    public function edit($studentId)
    {
        $student = Student::with('courses')->findOrFail($studentId);
        return view('instructor.courses.edit', compact('student'));
    }

    /**
     * Update the courses for a student.
     */
    public function update(Request $request, $studentId)
    {
        $student = Student::findOrFail($studentId);
        $data = $request->input('courses', []);

        foreach ($data as $courseId => $info) {
            // Make sure the course belongs to this student before updating
            $student->courses()->where('id', $courseId)->update([
                'course_name' => $info['course_name'],
                'credit_hour' => $info['credit_hour'],
            ]);
        }

        return redirect()->route('courses.overview')->with('success', 'Courses updated.');
    }

public function overview(Request $request)
{
    $searchId = $request->input('search');

    // Fetch students with related courses
    $studentsQuery = Student::with('courses');

    // If search input is provided, filter by student ID
    if ($searchId) {
        $studentsQuery->where('student_id', $searchId); // assuming 'student_id' is the unique ID used for search
    }

    $students = $studentsQuery->get();

    return view('instructor.courses.overview', compact('students', 'searchId'));
}

    public function destroy($studentId, $courseId)
{
    $course = \App\Models\Course::findOrFail($courseId);

    // Optionally verify this course belongs to the student
    if ($course->student_id != $studentId) {
        abort(403);
    }

    $course->delete();

    return redirect()->back()->with('success', 'Course deleted successfully.');
}


}
