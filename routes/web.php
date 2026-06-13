<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('dashboard');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', function (Request $request) {

    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');

})->name('logout');

/*
|--------------------------------------------------------------------------
| AUTH AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | CASHIER
    |--------------------------------------------------------------------------
    */
    Route::controller(CashierController::class)
        ->middleware('role:admin,cashier')
        ->group(function () {

            Route::get('/cashier', 'index')->name('cashier.index');
            Route::post('/cashier/add', 'add')->name('cashier.add');
            Route::delete('/cashier/remove/{id}', 'remove')->name('cashier.remove');
            Route::post('/cashier/pay', 'pay')->name('cashier.pay');
            Route::get('/cashier/receipt/{id}', 'receipt')->name('cashier.receipt');
        });

    /*
    |--------------------------------------------------------------------------
    | PRODUCTS
    |--------------------------------------------------------------------------
    */
    Route::resource('products', ProductController::class)
        ->middleware('role:admin');

    /*
    |--------------------------------------------------------------------------
    | USERS
    |--------------------------------------------------------------------------
    */
    Route::resource('users', UserController::class)
        ->middleware('role:admin');
});