<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    public function index(Request $request) 
    {
        $search = $request->search;
        $courses = Course::query()
            ->when($search, function ($query) use ($search) {
                $query->where('title','like',"%{$search}%")
                ->orWhere('description','like',"%{$search}%");
        })
        ->latest()
        ->paginate(5)
        ->withQueryString();
        
        $totalCourses = Course::count();
        
        return view('admin.courses', compact('courses','totalCourses'));
    }

    public function create()
    {
        return view('admin.create-course');
    }

    public function store(Request $request)
    {
        $request->validate([
        'title' => 'required|max:255',
        'description' => 'required',
        'image' => 'required|image',
        'duration' => 'required',
        'level' => 'required'
    ]);

    $path = $request->file('image')->store('courses','public');

    Course::create([
        'title' => $request->title,
        'description' => $request->description,
        'image' => $path,
        'duration' => $request->duration,
        'level' => $request->level
    ]);

        return redirect()->route('courses')->with('success','Course created');

    }
}
