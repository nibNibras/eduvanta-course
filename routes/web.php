<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\CourseController;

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

Route::get('/', function () {
    return view('index');
    });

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

    Route::get('/courses', [CourseController::class,'index'])->name('courses');

    Route::get('/courses/create', [CourseController::class,'create'])->name('courses.create');
    Route::post('/courses', [CourseController::class,'store'])->name('courses.store');
});

// User area
Route::middleware(['auth','check_role:user'])->group(function () {
    Route::get('/main', fn () => view('user.main'))->name('main');
});