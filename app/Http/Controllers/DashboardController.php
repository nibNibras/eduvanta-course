<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Lesson;

class DashboardController extends Controller
{
    // public function index()
    // {
    //     return view('admin.dashboard');
    // }

    public function index()
    {
        $totalUsers = User::count();
        $totalCourses = Course::count();
        $totalLessons = Lesson::count();
        $users = User::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalCourses',
            'totalLessons',
            'users'
        ));

    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect('/dashboard')->with('success','User deleted');
    }

    public function users()
    {
        $users = User::latest()->paginate();
        $totalUsers = User::count();

        return view('admin.users', compact('users','totalUsers'));
    }

    
}
