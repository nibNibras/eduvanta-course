<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;

// Route::get('/', function () {
//     return view('index');
// });

// Route::get('/login', fn () => view('auth.login'))->name('login');
// Route::post('/login', [AuthController::class, 'login']);

// Route::get('/register', fn () => view('auth.register'))->name('register');
// Route::post('/register', [AuthController::class, 'register']);

// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route::group(['middleware' => ['auth', 'check_role:admin']], function() {
//     Route::get('/dashboard', [DashboardController::class, 'index']);
//     Route::delete('/users/{id}', [DashboardController::class,'destroy'])->name('users.delete');
// });

// Route::group(['middleware' => ['auth', 'check_role:user']], function() {
//     Route::get('/views/index.blade.php', [DashboardController::class, 'index']);
// });

// Route::get('/views/index.blade.php', fn () => view('index'));


// Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
// Route::view('/users','admin.users')->name('users');
// Route::view('/courses','admin.courses')->name('courses');

// Route::get('/users', [UsersController::class,'index'])->name('users');
// Route::get('/users', [UsersController::class,'index'])->name('users.index');

// Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
// Route::get('/users', [DashboardController::class, 'users'])->name('users');


// Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
// Route::get('/users', [UserController::class,'index'])->name('users.index');
// Route::get('/courses', [CourseController::class,'index'])->name('courses.index');

// Route::get('/', function () {
//     return view('index');
//     })->name('home');

Route::get('/', function () {
    $courses = \App\Models\Course::with('lessons')
    ->withCount('enrollments')
    ->orderByDesc('enrollments_count')
    ->take(3)
    ->get();

    $browseCourses = \App\Models\Course::latest()->take(9)->get();

    return view('index', compact('courses','browseCourses'));
})->name('home');

// Auth routes
Route::get('/login', fn () => view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', fn () => view('auth.register'))->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin area
Route::middleware(['auth','check_role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
    Route::get('/users', [UsersController::class,'index'])->name('users');
    Route::delete('/users/{id}', [DashboardController::class,'destroy'])->name('users.delete');

    // Route::get('/courses', [CourseController::class,'index'])->name('courses');

    // Route::get('/courses/create', [CourseController::class,'create'])->name('courses.create');
    // Route::post('/courses', [CourseController::class,'store'])->name('courses.store');

    Route::get('/admin/courses',[CourseController::class,'index'])->name('admin.courses');
    Route::get('/admin/courses/create',[CourseController::class,'create'])->name('admin.courses.create');
    Route::post('/admin/courses',[CourseController::class,'store'])->name('admin.courses.store');
    Route::get('/admin/courses/{id}', [CourseController::class,'show'])->name('admin.courses.show');
    Route::get('/admin/courses/{id}/edit', [CourseController::class,'edit'])->name('admin.courses.edit');
    Route::put('/admin/courses/{id}', [CourseController::class,'update'])->name('admin.courses.update');
    Route::delete('/admin/courses/{id}', [CourseController::class,'destroy'])->name('admin.courses.destroy');

    Route::get('/admin/courses/{id}/lessons/create', [CourseController::class,'createLesson'])->name('admin.lessons.create');
    Route::post('/admin/courses/{id}/lessons', [CourseController::class,'storeLesson'])->name('admin.lessons.store');
    Route::delete('/admin/lessons/{id}', [CourseController::class,'deleteLesson'])->name('admin.lessons.delete');

    Route::get('/admin/lessons/{id}/edit',[CourseController::class,'editLesson'])->name('admin.lessons.edit');
    Route::put('/admin/lessons/{id}',[CourseController::class,'updateLesson'])->name('admin.lessons.update');
    Route::delete('/admin/lessons/{id}',[CourseController::class,'deleteLesson'])->name('admin.lessons.delete');

    Route::post('/lesson/{id}/up',[CourseController::class,'moveUp'])->name('lesson.up');
    Route::post('/lesson/{id}/down',[CourseController::class,'moveDown'])->name('lesson.down');
    
});




// User area
Route::middleware(['auth','check_role:user'])->group(function () {
    Route::get('/main', [UsersController::class,'dashboard'])->name('main');
    
    Route::get('/courses', [CourseController::class,'indexUser'])->name('courses.index');
    
    Route::get('/courses/{id}', [CourseController::class,'showUserCourse'])->name('courses.show');
    
    Route::get('/my-courses', [UsersController::class,'myCourses'])->name('my-courses');
    
    Route::post('/courses/{course}/enroll', [CourseController::class,'enroll'])->name('courses.enroll');
    
    Route::post('/lesson/{lesson}/complete',[CourseController::class,'completeLesson'])->name('lesson.complete');
    
    Route::get('/lesson/{lesson}', [CourseController::class,'showLesson'])->name('lesson.show');
});



Route::get('/browse-courses', [CourseController::class, 'browse'])->name('courses.browse');

Route::get('/course/{id}', [CourseController::class, 'showPublicCourse'])->name('course.detail');
            