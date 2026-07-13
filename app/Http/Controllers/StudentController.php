<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;

class StudentController extends Controller
{
    public function dashboard()
    {
        $myCourses = Auth::user()
        ->enrollments()
        ->with('course')
        ->get()
        ->pluck('course');

        $enrolledIds = Auth::user()
            ->enrollments()
            ->pluck('course_id');

        $browseCourses = Course::whereNotIn('id',$enrolledIds)->take(6)->get();

        return view('user.main', compact('myCourses','browseCourses'));

    }
}
