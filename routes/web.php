<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

// Breeze Auth Routes
require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $userId = Auth::id();

        $total   = \App\Models\Attendance::where('user_id', $userId)->count();
        $present = \App\Models\Attendance::where('user_id', $userId)->where('status', 'Present')->count();
        $late    = \App\Models\Attendance::where('user_id', $userId)->where('status', 'Late')->count();
        $absent  = \App\Models\Attendance::where('user_id', $userId)->where('status', 'Absent')->count();

        return view('dashboard', compact('total', 'present', 'late', 'absent'));
    })->name('dashboard');

    // Attendance
    Route::resource('attendance', AttendanceController::class);

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});