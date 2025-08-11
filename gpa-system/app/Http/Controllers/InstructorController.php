<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class InstructorController extends Controller
{
    /**
     * Show instructor dashboard.
     */
    public function dashboard()
    {
        $totalStudents = Student::count();

        return view('dashboard', compact('totalStudents'));
    }

    /**
     * Show instructor profile (optional).
     */
    public function profile()
    {
        return view('profile');
    }
}
