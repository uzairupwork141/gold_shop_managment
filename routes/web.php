<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Symfony\Bundle\FrameworkBundle\Routing\Router;

Route::get('loginpage', function () {
    return inertia('auth/login');
});


Route::get('registerpage', function () {
    return inertia('auth/register');
});




Route::post('login', [UserController::class, 'login']);

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    Route::post('/logout', function (Request $request) {

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('auth/login');

    })->name('logout');

});