<?php

use App\Models\Course;

use App\Models\Student;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/student/create', function () {
    return view('student.create');
});

Route::post('/student', function (Request $request) {

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    $student = Student::create($validated);

    return redirect('/students')
        ->with('success', "Student {$student->name} created successfully!");
});

Route::get('/students', function () {
    $students = Student::all();

    return view('student.list', [
        'students' => $students
    ]);
});

Route::get('/students/{id}', function ($id) {

    $student = Student::findOrFail($id);

    return view('student.detail', [
        'student' => $student
    ]);

});

Route::get('/students/{id}/edit', function ($id) {

    $student = Student::findOrFail($id);

    return view('student.edit', [
        'student' => $student
    ]);

});

Route::put('/students/{id}', function (Request $request, $id) {

    $student = Student::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:students,email,' . $student->id,
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string',
        'date_of_birth' => 'nullable|date',
    ]);

    $student->update($validated);

    return redirect('/students/' . $student->id)
        ->with('success', 'Student updated successfully!');

});


Route::delete('/students/{id}', function ($id) {

    $student = Student::findOrFail($id);

    $student->delete();

    return redirect('/students')
        ->with('success', 'Student deleted successfully!');

});

// Display Course Create Form
Route::get('/courses/create', function () {
    return view('course.create');
});

// Store Course
Route::post('/courses', function (Request $request) {

    $validated = $request->validate([
        'course_name' => 'required|string|max:255',
        'course_code' => 'required|string|max:50|unique:courses,course_code',
        'description' => 'nullable|string|max:1000',
        'duration' => 'required|string|max:100',
    ]);

    $course = Course::create($validated);

    return redirect('/courses')
        ->with('success', 'Course created successfully!');
});

// Display Course List
Route::get('/courses', function () {
    $courses = Course::all();

    return view('course.list', [
        'courses' => $courses
    ]);
});

// Display Course Details
Route::get('/courses/{id}', function ($id) {
    $course = Course::findOrFail($id);

    return view('course.detail', [
        'course' => $course
    ]);
});

// Display Course Edit Form
Route::get('/courses/{id}/edit', function ($id) {
    $course = Course::findOrFail($id);

    return view('course.edit', [
        'course' => $course
    ]);
});

// Update Course
Route::put('/courses/{id}', function (Request $request, $id) {

    $course = Course::findOrFail($id);

    $validated = $request->validate([
        'course_name' => 'required|string|max:255',
        'course_code' => 'required|string|max:50|unique:courses,course_code,' . $course->id,
        'description' => 'nullable|string|max:1000',
        'duration' => 'required|string|max:100',
    ]);

    $course->update($validated);

    return redirect('/courses/' . $course->id)
        ->with('success', 'Course updated successfully!');
});

// Delete Course
Route::delete('/courses/{id}', function ($id) {

    $course = Course::findOrFail($id);
    $course->delete();

    return redirect('/courses')
        ->with('success', 'Course deleted successfully!');
});