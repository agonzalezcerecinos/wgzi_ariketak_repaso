<?php

use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ModuleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;



Route::get('/', [HomeController::class, 'index'])->name('home');

// // Ikasleen zerrenda
// Route::get('/students', [StudentController::class, 'index'])->name('students.index');

// // Ikasle bati alta emateko
// Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');

// Route::post('/students', [StudentController::class, 'store'])->name('students.store');

// // SI TIENE VARIABLES SIEMPRE ABAJO DEL TODO POR QUE SI NO LO INTERPRETA MAL
// // Ikasle baten fitxa ikusteko
// Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');

// // Ikasle bat aldatzeko
// Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
// Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');

// // Ikasle bat ezabatzeko
// Route::get('/students/{student}/delete', [StudentController::class, 'delete'])->name('students.delete');
// Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');



Route::get('/students/{student}/delete', [StudentController::class, 'delete'])->name('students.delete');

Route::get('/teachers/{teacher}/delete', [TeacherController::class, 'delete'])->name('teachers.delete');


Route::get('/modules/{module}/delete', [ModuleController::class, 'delete'])->name('modules.delete');



Route::get('/students/{student}/enrollments/edit', [EnrollmentController::class, 'edit'])
    ->name('students.enrollments.edit');

Route::put('/students/{student}/enrollments', [EnrollmentController::class, 'update'])
    ->name('students.enrollments.update');

Route::get('/students/{student}/notes_modules', [StudentController::class, 'notes_modules'])->name('students.notes_modules');


// Ikasleen CRUD ibilbideak
Route::resource('students', StudentController::class);

Route::resource('teachers', TeacherController::class);

Route::resource('modules', ModuleController::class);








// Route::get('/', function () {
//     return view('welcome');
// });
