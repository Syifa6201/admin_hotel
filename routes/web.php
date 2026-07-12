<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;


/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    return redirect()->route('login');

});


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function(){


        Route::get('/dashboard',
            [DashboardController::class,'index']
        )->name('dashboard');


        Route::resource('rooms',
            RoomController::class);


        Route::resource('reservations',
            ReservationController::class)
            ->except(['create','store']);


        Route::resource('payments',
            PaymentController::class)
            ->except(['create','store']);


        Route::resource('customers',
            CustomerController::class)
            ->only(['index','show']);


        Route::get('/reports',
            [ReportController::class,'index'])
            ->name('reports.index');


        Route::get('/reports/pdf',
            [ReportController::class,'pdf'])
            ->name('reports.pdf');


        Route::get('/settings',
            [SettingController::class,'index'])
            ->name('settings.index');


        Route::post('/settings',
            [SettingController::class,'update'])
            ->name('settings.update');


    });



/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/


Route::middleware('auth')->group(function(){


    Route::get('/profile',
        [ProfileController::class,'edit'])
        ->name('profile.edit');


    Route::patch('/profile',
        [ProfileController::class,'update'])
        ->name('profile.update');


    Route::delete('/profile',
        [ProfileController::class,'destroy'])
        ->name('profile.destroy');


});



require __DIR__.'/auth.php';