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


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
});
// require __DIR__.'/auth.php';
