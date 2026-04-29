<?php
use App\Http\Controllers\studentController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', function () {
    return view('home');
});

// Student Routes
route::get('/students', [studentController::class, 'index'])->name('students.index');
// Route::get('/students', [studentController::class, 'index'])->name('students.index');
route::get('/students/create', [studentController::class, 'create'])->name('students.create');
route::post('/students', [studentController::class, 'store'])->name('students.store');
route::get('/students/{student}', [studentController::class, 'show'])->name('students.show');
route::get('/students/{student}/edit', [studentController::class, 'edit'])->name('students.edit');
route::put('/students/{student}', [studentController::class, 'update'])->name('students.update');
route::delete('/students/{student}', [studentController::class, 'destroy'])->name('students.destroy');