<?php
use App\Http\Controllers\StudentsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

 Route::get('/student', function () {
    return view('student');
});
 
Route::get('/profile', function () {
    $name = "Jhun Bart";
    $course = "BSIT";
    $section = "IT-2A";
 
    return view('profile', compact('name', 'course', 'section'));
});

Route::get('/studentinfo', [StudentController::class, 'index']);


Route::get('/', function () {
    return "Welcome to the YUEM Student management System";
});

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return "Admin Dashboard";
    });

    Route::get('/students', function () {
        return "Admin Student List";
    });
});


Route::get('/students-view', function () {
    return view('students'); 
});


Route::get('/students-controller', [StudentsController::class, 'index']);


Route::get('/student/{id}', function ($id) {
    return "Student ID: " . $id;
});


Route::put('/student/update', function () {
    return "Student Updated!";
});

Route::get('/studentss', function () {
    return view('studentss', [
        'name' => 'Carl Joseph O. Angga', 
        'subjects' => ['Programming', 'Database', 'Networking', 'Human-Computer Interaction', 'Software Development'],
        'isEnrolled' => true
    ]);
});
 
 

