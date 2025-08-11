<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    /**
     * Show form to add a new student.
     */
    public function create()
    {
        return view('instructor.students.create');
    }

    /**
     * Store new student and user account in the database.
     */
   public function store(Request $request)
{
    $validated = $request->validate([
        'name'       => 'required|string|max:255',
        'email'      => 'required|email|unique:users,email',
        'student_id' => 'required|string|max:50|unique:students,student_id',
        'department' => 'required|string|max:255',
        'year'       => 'required|string|max:50',
        'semester'   => 'required|string|max:50',
    ]);

    //  Use default password: 12345678
    $defaultPassword = '12345678';

    // Step 1: Create the user account
    $user = User::create([
        'name'     => $validated['name'],
        'email'    => $validated['email'],
        'password' => Hash::make($defaultPassword),
        'role'     => 'student',
    ]);

    // Step 2: Create student profile linked to user
    Student::create([
        'user_id'   => $user->id,
        'name'      => $validated['name'],
        'student_id'=> $validated['student_id'],
        'department'=> $validated['department'],
        'year'      => $validated['year'],
        'semester'  => $validated['semester'],
        'email'     => $validated['email'],
    ]);

    return redirect()->route('students.index')->with('success', 'Student registered successfully. Default password: 12345678');
}


    /**
     * List all students.
     */
    public function index()
    {
        $students = Student::all();
        return view('instructor.students.index', compact('students'));
    }

    /**
     * Show edit form for a specific student.
     */
    public function edit(Student $student)
    {
        return view('instructor.students.edit', compact('student'));
    }

    /**
     * Update the student info.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'student_id' => 'required|string|max:50|unique:students,student_id,' . $student->id,
            'department' => 'required|string|max:255',
            'year'       => 'required|string|max:50',
            'semester'   => 'required|string|max:50',
        ]);

        $student->update($validated);

        // Optionally also update the linked user name
        if ($student->user) {
            $student->user->update(['name' => $validated['name']]);
        }

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    /**
     * Remove the specified student from the database.
     */
    public function destroy(Student $student)
    {
        // Delete user first to avoid orphaned records
        if ($student->user) {
            $student->user->delete();
        }

        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}
