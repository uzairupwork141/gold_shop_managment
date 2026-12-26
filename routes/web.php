
<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Inertia\Inertia;


Route::middleware('guest')->group(function () {
    Route::get('loginpage', function () {
        return Inertia::render('auth/login');
    })->name('login');
    Route::post('/login', [UserController::class, 'login'])
    ->name('login.submit');

    Route::get('registerpage', function () {
        return Inertia::render('auth/register');
    })->name('register');

    Route::post('register', [UserController::class, 'registeruser']);

});
// Protected routes
Route::middleware(['auth'])->group(function () {

    // Admin dashboard
    Route::get('/', function () {
        return Inertia::render('dashboards/admin_dashboard');
    })->name('dashboard');


    //category paths for admin
    Route::get('category',[CategoryController::class,'index']);


    // Logout
    Route::post('logout', function (Request $request) {

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');

    })->name('logout');

});
