<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\NoteController;
use App\Models\Task;
use App\Models\Note;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// DASHBOARD: Diperketat agar sinkron dengan Session & User Login
Route::get('/dashboard', function () {
    $user = Auth::user();

    // Mengambil data hanya milik user yang login (Pastikan kolom user_id sudah ada di DB)
    // Jika belum ada user_id di DB, gunakan Task::count() seperti sebelumnya
    $total   = Task::count(); 
    $selesai = Task::where('status', 'completed')->count();
    $belum   = Task::where('status', '!=', 'completed')->count();
    
    $tasks   = Task::latest()->take(5)->get();
    $recentNotes = Note::latest()->take(4)->get();

    return view('dashboard', compact('total', 'selesai', 'belum', 'tasks', 'recentNotes'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Tasks
    Route::patch('tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
    Route::resource('tasks', TaskController::class);

    // Notes
    Route::resource('notes', NoteController::class);


    //Categories
    Route::resource('categories', CategoryController::class);
});

require __DIR__.'/auth.php';