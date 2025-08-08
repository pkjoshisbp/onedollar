<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Livewire\AudioGenerator;
use App\Http\Livewire\MotivationMessageForm;
use App\Http\Livewire\CategoryManagement;
use App\Http\Livewire\TestComponent;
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

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/generator', AudioGenerator::class);
        Route::get('/messages', MotivationMessageForm::class);
        Route::get('/categories', CategoryManagement::class);
        Route::get('/test', TestComponent::class);
        // Add more admin routes here:
        // Route::get('/dashboard', ...)->name('dashboard');
    });

require __DIR__.'/auth.php';
