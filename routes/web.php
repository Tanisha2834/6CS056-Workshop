
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    return view('home');
});

Route::get('/hello', function () {
    return 'Hello, Laravel!';
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/greet/{name}', function (string $name) {
    return 'Hello, ' . $name . '!';
});

// Guest Routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

});

// Authenticated Routes
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Course Search Route
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Student Data Route
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Resource Routes
    Route::resource('courses', CourseController::class);

    Route::resource('students', StudentController::class);

});
