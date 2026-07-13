<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Enrollment;

class CourseController extends Controller
{
    public function index(Request $request) 
    {
        $search = $request->search;
        $courses = Course::query()
            ->when($search, function ($query) use ($search) {
                $query->where('title','like',"%{$search}%")
                ->orWhere('level','like',"%{$search}%");
        })
        ->latest()
        ->simplePaginate(10)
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

            return redirect()->route('admin.courses')->with('success','Course created');

    }

    // public function destroy($id)
    // {
    //     $course = Course::findOrFail($id);
    //     $course->delete();

    //     return redirect()->route('admin.courses')->with('success','Course berhasil dihapus');
    // }

    public function show($id)
    {
        $course = Course::with('lessons')->findOrFail($id);
        return view('admin.course-detail', compact('course'));
    }
    

    public function edit($id)
    {
        $course = Course::findOrFail($id);
        return view('admin.edit-course', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'duration' => 'required',
            'level' => 'required'
        ]);

        if($request->hasFile('image')){
            $path = $request->file('image')->store('courses','public');
            $course->image = $path;
        }

        $course->update([
            'title' => $request->title,
            'description' => $request->description,
            'duration' => $request->duration,
            'level' => $request->level
        ]);

        return redirect()->route('admin.courses')->with('success','Course updated');

    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();

        return redirect()->route('admin.courses')->with('success','Course deleted');

    }




    public function createLesson($id)
    {
        $course = Course::findOrFail($id);
        return view('admin.create-lesson', compact('course'));
    }

    public function storeLesson(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'nullable'
        ]);

        $course = Course::findOrFail($id);

        $order = $course->lessons()->count() + 1;

        Lesson::create([
            'course_id' => $course->id,
            'title' => $request->title,
            'content' => $request->content,
            'order' => $order
        ]);

        $course->increment('lessons_count');

        return redirect()->route('admin.courses.show',$id)->with('success','Lesson added');

    }

    public function editLesson($id)
    {
        $lesson = Lesson::findOrFail($id);
        $course = Course::findOrFail($lesson->course_id);

        return view('admin.edit-lesson', compact('lesson','course'));

    }

    public function updateLesson(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'nullable'
        ]);

        $lesson = Lesson::findOrFail($id);

        $lesson->update([
            'title' => $request->title,
            'content' => $request->content
        ]);

        return redirect()
            ->route('admin.courses.show', $lesson->course_id)
            ->with('success','Lesson updated');

    }

    public function deleteLesson($id)
    {
        $lesson = Lesson::findOrFail($id);
        $courseId = $lesson->course_id;
        $deletedOrder = $lesson->order;

        $lesson->delete();

        Course::where('id',$courseId)->decrement('lessons_count');

        Lesson::where('course_id',$courseId)
            ->where('order','>', $deletedOrder)
            ->decrement('order');

        return back()->with('success','Lesson deleted');
    }

    public function moveUp($id)
    {
        $lesson = Lesson::findOrFail($id);

        $prevLesson = Lesson::where('course_id',$lesson->course_id)
            ->where('order','<',$lesson->order)
            ->orderBy('order','desc')
            ->first();

        if(!$prevLesson) return back();

        $temp = $lesson->order;
        $lesson->order = $prevLesson->order;
        $prevLesson->order = $temp;

        $lesson->save();
        $prevLesson->save();

        return back();

    }

    public function moveDown($id)
    {
        $lesson = Lesson::findOrFail($id);

        $nextLesson = Lesson::where('course_id',$lesson->course_id)
            ->where('order','>',$lesson->order)
            ->orderBy('order','asc')
            ->first();

            if(!$nextLesson) return back();

        $temp = $lesson->order;
        $lesson->order = $nextLesson->order;
        $nextLesson->order = $temp;

        $lesson->save();
        $nextLesson->save();

        return back();
    }

    public function showUserCourse($id)
    {
        $course = Course::with('lessons')->findOrFail($id);

        $isEnrolled = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $id)
            ->exists();

        return view('user.course-detail', compact('course','isEnrolled'));
    }

    public function indexUser(Request $request)
    {
        $search = $request->search;

        $courses = Course::query()
            ->when($search, function ($query) use ($search) {
                $query->where('title','LIKE',"%{$search}%")
                    ->orWhere('level','LIKE',"%{$search}%");
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('user.courses', compact('courses'));
    }

    public function enroll(Course $course)
    {
        Enrollment::firstOrCreate([
        'user_id' => auth()->id(),
        'course_id' => $course->id
        ]);

        return redirect()->route('my-courses');
    }

    public function completeLesson(Lesson $lesson)
    {
        auth()->user()->completedLessons()->syncWithoutDetaching([$lesson->id]);
        return redirect()->route('courses.show', $lesson->course_id)
            ->with('success','Lesson completed');
    }

    public function showLesson(Lesson $lesson)
    {
        $isEnrolled = Enrollment::where('user_id', auth()->id())
        ->where('course_id', $lesson->course_id)
        ->exists();

        if(!$isEnrolled){
            return redirect()->route('courses.show',$lesson->course_id);
        }

        $lesson->load('course');
        $course = $lesson->course;

        return view('user.lesson', compact('lesson','course'));
    }

    public function browse(Request $request)
    {
        $search = $request->search;

        $browseCourses = Course::when($search, function ($query) use ($search) {
            $query->where('title','like',"%{$search}%")
                ->orWhere('description','like',"%{$search}%");
        })->latest()->get();

        return view('courses', compact('browseCourses'));
    }

    public function showPublicCourse($id)
    {
        $course = Course::withCount('lessons')->findOrFail($id);
        return view('course-detail', compact('course'));
    }

    public function mainUser()
    {
        $user = auth()->user();

        $myCourses = Enrollment::where('user_id',$user->id)
            ->with('course')
            ->get()
            ->pluck('course');

        $courses = Course::latest()->take(3)->get(); 

        return view('user.main', compact('myCourses','courses'));
    }
}
