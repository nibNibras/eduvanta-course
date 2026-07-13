<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Enrollment;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class UsersController extends Controller
{
    public function index(Request $request)
    {
    $search = $request->search;

    $users = User::query()
    ->when($search, function ($query) use ($search) {
        $query->where('name','LIKE',"%{$search}%")
              ->orWhere('email','LIKE',"%{$search}%");
    })
    ->latest()
    ->paginate(10)
    ->withQueryString();

    $totalUsers = User::count();

    return view('admin.users', compact('users','totalUsers'));
    }

    public function dashboard()
{
$myCourses = Enrollment::with('course')
->where('user_id', Auth::id())
->get()
->pluck('course');

$browseCourses = Course::withCount('enrollments')
    ->orderByDesc('enrollments_count')
    ->take(3)
    ->get();

return view('user.main', compact('myCourses','browseCourses'));

}

    public function myCourses()
    {
        $courses = Enrollment::with('course.lessons')
            ->where('user_id', Auth::id())
            ->get()
            ->pluck('course');

        return view('user.my-courses', compact('courses'));

    }
}
