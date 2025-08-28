<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Student routes
Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::post('/students', [StudentController::class, 'store'])->name('students.store');
Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

// Attendance routes
Route::get('/attendance/today', [AttendanceController::class, 'today'])->name('attendance.today');
Route::post('/attendance/today', [AttendanceController::class, 'storeToday'])->name('attendance.today.store');
Route::get('/attendance/{student}', [AttendanceController::class, 'show'])->name('attendance.show');
