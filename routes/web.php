<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EntrepriseConstructionController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AuthController;


Route::get('/', function () {
    return view('welcome');
});


// Construction Companies Routes
Route::resource('entreprise_constructions', EntrepriseConstructionController::class);

// Projects Routes
Route::resource('projects', ProjectController::class);
Route::post('projects/{project}/start', [ProjectController::class, 'start'])->name('projects.start');
Route::post('projects/{project}/finish', [ProjectController::class, 'finish'])->name('projects.finish');

// Employees Routes
Route::resource('employees', EmployeeController::class);

// Clients Routes
Route::resource('clients', ClientController::class);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    // Toutes vos routes protégées ici
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('clients', ClientController::class);
    Route::resource('employees', EmployeeController::class);
    Route::resource('projects', ProjectController::class);
});