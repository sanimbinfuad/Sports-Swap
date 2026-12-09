<?php

use App\Http\Controllers\LearningGoalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SportController as AdminSportController;
use App\Http\Controllers\SportController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BlockController;
use App\Http\Controllers\ReportController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/deactivate', [ProfileController::class, 'deactivate'])->name('profile.deactivate');
});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        //Route::view('/sports', 'admin.coming-soon', ['title' => 'Sports'])->name('sports.index');
        Route::resource('sports', AdminSportController::class)->except(['show', 'destroy']);
        Route::patch('sports/{sport}/toggle', [AdminSportController::class, 'toggle'])->name('sports.toggle');
        Route::view('/users', 'admin.coming-soon', ['title' => 'Users'])->name('users.index');
        Route::view('/reports', 'admin.coming-soon', ['title' => 'Reports'])->name('reports.index');
        Route::view('/support', 'admin.coming-soon', ['title' => 'Support'])->name('support.index');
        Route::view('/settings', 'admin.coming-soon', ['title' => 'Settings'])->name('settings.edit');

        // Venue Management
        Route::resource('venues', VenueController::class)->except(['show']);
    });

Route::view('/about', 'about')->name('about');

Route::get('/sports', [SportController::class, 'index'])->name('sports.index');

// Public Venue Discovery
Route::get('/venues', [VenueController::class, 'index'])->name('venues.index');
Route::get('/venues/{venue}', [VenueController::class, 'show'])->name('venues.show');

Route::middleware('auth')->group(function () {
    Route::resource('skills', SkillController::class)->except(['show']);
    Route::resource('goals', LearningGoalController::class)->except(['show']);
    Route::view('/matches', 'coming-soon', ['title' => 'Matches'])->name('matches.index');
    Route::view('/swaps', 'coming-soon', ['title' => 'Swaps'])->name('swaps.index');
});


Route::middleware('auth')->group(function () {
    // Member discovery and profiles
    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::get('/members/{user}', [MemberController::class, 'show'])->name('members.show');

    // Blocking
    Route::get('/blocked-users', [BlockController::class, 'index'])->name('blocks.index');
    Route::post('/members/{user}/block', [BlockController::class, 'store'])->name('members.block');
    Route::delete('/members/{user}/block', [BlockController::class, 'destroy'])->name('members.unblock');

    // Reporting
    Route::get('/members/{user}/report', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/members/{user}/report', [ReportController::class, 'store'])->name('reports.store');
    Route::get('/my-reports', [ReportController::class, 'index'])->name('reports.index');
});



require __DIR__.'/auth.php';
