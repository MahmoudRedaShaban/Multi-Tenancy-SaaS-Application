<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisteredTenantController;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Request;



logger('web LOADED');

Route::domain(config('tenancy.central_domains')[0])->group(function(){



Route::get('/', function (Request $request) {
    return view('welcome');
});


Route::name('register.')->group(function(){
    Route::get('/register', [RegisteredTenantController::class, 'create'])->name('company');
    Route::post('/register', [RegisteredTenantController::class, 'store'])->name('store');
});



});
// require __DIR__.'/auth.php';
