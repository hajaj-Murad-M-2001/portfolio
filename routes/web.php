<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ExperienceController;
use App\Models\Project;

// Display the portfolio homepage
Route::get('/', [HomeController::class, 'index']);

// Handle contact form submissions
Route::post('/contact', [HomeController::class, 'storeMessage'])
    ->name('contact.store');

// Display the About page
Route::get('/about', [AboutController::class, 'index'])
    ->name('about');

// Display English portfolio projects only
Route::get('/projects', function () {
    $projects = Project::whereIn('github', [
        'https://github.com/hajaj-Murad-M-2001/NexaBill',
        'https://github.com/hajaj-Murad-M-2001/document-assistant',
        'https://github.com/hajaj-Murad-M-2001/crm-system',
        'https://github.com/hajaj-Murad-M-2001/support-tickets',
        'https://github.com/hajaj-Murad-M-2001/inventory-ms',
        'https://github.com/hajaj-Murad-M-2001/finance-dashboard',
        'https://github.com/hajaj-Murad-M-2001/job-app-tracker',
        'https://github.com/hajaj-Murad-M-2001/clean-blog',
    ])->orderBy('sort_order')->get();

    return view('projects', compact('projects'));
})->name('projects');

// Display the Experience page
Route::get('/experience', [ExperienceController::class, 'index'])
    ->name('experience');
