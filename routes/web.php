<?php

use Illuminate\Support\Facades\Route;

// === Homepage ===
Route::get('/', function () {
    return view('website.one');
})->name('one');

// === Two.php Page (Existing) ===
Route::get('/two', function () {
    return view('website.two');
})->name('two');

// === Assessment & Enrollment Modals ===

// 🔹 Assessment Modal Buttons
Route::get('/college-quiz', function () {
    return view('website.CollegeQuiz');
})->name('college.quiz');

Route::get('/shs-quiz', function () {
    return view('website.ShsQuiz');
})->name('shs.quiz');

// 🔹 Enrollment Modal Buttons
Route::get('/college-enrollment', function () {
    return view('website.CollegeEnrollment');
})->name('college.enrollment');

Route::get('/shs-enrollment', function () {
    return view('website.ShsEnrollment');
})->name('shs.enrollment');

// 🔹 Main Enrollment Page (for "Proceed to Online Enrollment" button)
Route::get('/enrollment', function () {
    return view('website.Enrollment');
})->name('enrollment');