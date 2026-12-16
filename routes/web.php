<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', function () {
    $userId = Auth::id();

    $totalTasks = Task::where('user_id', $userId)->count();

    $pendingTasks = Task::where('user_id', $userId)
        ->where('status', 'pending')
        ->count();

    $completedTasks = Task::where('user_id', $userId)
        ->where('status', 'completed')
        ->count();

    $recentTasks = Task::where('user_id', $userId)
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'totalTasks',
        'pendingTasks',
        'completedTasks',
        'recentTasks'
    ));
})->middleware(['auth'])->name('dashboard');


//ini buat menampilkan data task yang dimiliki sama user
Route::resource('tasks', TaskController::class)->middleware('auth');

// Route Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');
});

require __DIR__ . '/auth.php';
