<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Result;
use App\Models\Student;

class ResultController extends Controller
{
    public function create($studentId, $courseId)
{
    $student = \App\Models\Student::findOrFail($studentId);
    $course = $student->courses->where('id', $courseId)->first();

    if (!$course) {
        abort(404, 'Course not found for this student.');
    }

    return view('instructor.results.create', compact('student', 'course'));
}


    public function show($studentId)
    {
        $results = Result::whereHas('course', fn($q) => $q->where('student_id', $studentId))->get();

        $totalPoints = 0;
        $totalCredits = 0;

        foreach ($results as $result) {
            $totalPoints += $result->grade_point * $result->course->credit_hour;
            $totalCredits += $result->course->credit_hour;
        }

        $gpa = $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : 0;

        $student = Student::findOrFail($studentId);

        return view('instructor.results.show_results', compact('student', 'results', 'gpa'));
    }


    public function index()
    {
        $students = Student::with(['courses.result'])
            ->get()
            ->map(function ($student) {
                $totalPoints = 0;
                $totalCredits = 0;

                foreach ($student->courses as $course) {
                    $result = $course->result;
                    if ($result) {
                        $totalPoints += $result->grade_point * $course->credit_hour;
                        $totalCredits += $course->credit_hour;
                    }
                }

                $student->gpa = $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : 0;
                return $student;
            })
            ->sortByDesc('gpa');

        return view('instructor.results.index', compact('students'));
    }

    public function store(Request $request, $studentId, $courseId)
{
    $score = $request->input('score');

    Result::updateOrCreate(
        ['student_id' => $studentId, 'course_id' => $courseId],
        [
            'score' => $score,
            'letter_grade' => $this->getLetterGrade($score),
            'grade_point' => $this->getGradePoint($score)
        ]
    );

    return redirect()->route('results.editAll', $studentId)->with('success', 'Result added!');
}

    public function edit($studentId, $courseId)
{
    $student = \App\Models\Student::findOrFail($studentId);
    $course = $student->courses->where('id', $courseId)->first();

    if (!$course) {
        abort(404, 'Course not found for this student.');
    }

    return view('instructor.results.edit', compact('student', 'course'));
}

    public function update(Request $request, $studentId, $courseId)
{
    $score = $request->input('score');

    Result::updateOrCreate(
        ['student_id' => $studentId, 'course_id' => $courseId],
        [
            'score' => $score,
            'letter_grade' => $this->getLetterGrade($score),
            'grade_point' => $this->getGradePoint($score)
        ]
    );

    return redirect()->route('results.editAll', $studentId)->with('success', 'Result updated!');
}

    // NEW method to update all scores in bulk for all students and courses
    public function updateAll(Request $request)
{
    $scoresInput = $request->input('scores', []);

    foreach ($scoresInput as $studentId => $coursesScores) {
        foreach ($coursesScores as $courseId => $score) {
            $score = ($score === 'NG' || $score === null || $score === '') ? null : (int)$score;

            // Check that the course and student exist
            if (!\App\Models\Course::where('id', $courseId)->exists() ||
                !\App\Models\Student::where('id', $studentId)->exists()) {
                continue;
            }

            $letterGrade = $this->getLetterGrade($score);
            $gradePoint = $this->getGradePoint($score);

            Result::updateOrCreate(
                ['course_id' => $courseId, 'student_id' => $studentId], //  include student_id
                [
                    'score' => $score,
                    'letter_grade' => $letterGrade,
                    'grade_point' => $gradePoint,
                ]
            );
        }
    }

    return redirect()->route('results.index')->with('success', 'All scores updated successfully.');
}


   public function editAll(Request $request)
{
    // Prepare query with nested eager loading
    $query = Student::with(['courses.result']);

    // If search input is provided, filter by student_id
    if ($request->has('search') && $request->search !== '') {
        $query->where('student_id', $request->search);
    }

    // Execute the query
    $students = $query->get();

    // Return the view with filtered (or all) students
    return view('instructor.results.edit_all', compact('students'));
}
    /**
     * Convert numeric score to letter grade.
     */
    private function getLetterGrade($score)
    {
        if ($score === null) {
            return 'NG'; // No Grade
        }

        if ($score >= 90) return 'A+';
        if ($score >= 85) return 'A';
        if ($score >= 80) return 'A-';
        if ($score >= 75) return 'B+';
        if ($score >= 70) return 'B';
        if ($score >= 65) return 'B-';
        if ($score >= 60) return 'C+';
        if ($score >= 50) return 'C';
        if ($score >= 45) return 'D';
        return 'F';
    }

    /**
     * Convert numeric score to grade point.
     */
    private function getGradePoint($score)
    {
        if ($score === null) {
            return 0.00; // No Grade
        }

        if ($score >= 90) return 4.0;
        if ($score >= 85) return 4.0;
        if ($score >= 80) return 3.75;
        if ($score >= 75) return 3.5;
        if ($score >= 70) return 3.0;
        if ($score >= 65) return 2.75;
        if ($score >= 60) return 2.5;
        if ($score >= 50) return 2.0;
        if ($score >= 45) return 1.0;
        return 0.0;
    }
}
