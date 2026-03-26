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


// Part 1: Simple text responses
Route::get('/', function () {
    return "Welcome to the YUEM Student management System";
});

// Part 2: Route Groups (Organization)
// This makes URLs look like: yoursite.com/admin/dashboard
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return "Admin Dashboard";
    });

    Route::get('/students', function () {
        return "Admin Student List";
    });
});


// Part 3: Connect to the View
Route::get('/students-view', function () {
    return view('students'); 
});

// Part 4: Connect to the Controller
Route::get('/students-controller', [StudentsController::class, 'index']);

// Part 5: URL Parameters (Route Model Binding)
Route::get('/student/{id}', function ($id) {
    return "Student ID: " . $id;
});

// Part 7: The Update Route (Handles the form submission)
Route::put('/student/update', function () {
    return "Student Updated!";
});
