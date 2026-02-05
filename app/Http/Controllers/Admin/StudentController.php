<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;

class StudentController extends Controller
{
    /**
     * Display all students
     */
    public function index()
    {
        // Get all students, you can paginate if needed
        $students = Student::orderBy('name', 'asc')->get();

        return view('admin.students', compact('students'));
    }
}
