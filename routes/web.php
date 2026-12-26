
<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Inertia\Inertia;

// Login page
Route::get('loginpage', function () {
    return Inertia::render('auth/login');
})->name('login');

// Register pagea 
Route::get('registerpage', function () {
    return Inertia::render('auth/register');
})->name('register');

// Login submission
Route::post('/login', [UserController::class, 'login'])
    ->name('login.submit');

Route::post('register', [UserController::class, 'registeruser']);
// Protected routes
Route::middleware(['auth'])->group(function () {

    // Admin dashboard
    Route::get('/', function () {
        return Inertia::render('dashboards/admin_dashboard');
    })->name('dashboard');

    // Logout
    Route::post('/logout', function (Request $request) {

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');

    })->name('logout');

});
