<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CarController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [FrontendController::class,'index']);


Route::get('/car-enquiry', [CustomerController::class,'create']);
Route::post('/car-enquiry', [CustomerController::class,'store'])->name('enquiry.store');


Route::get('/admin', [AdminController::class,'dashboard']);

Route::prefix('admin')->group(function(){
    Route::get('banner', [BannerController::class,'edit']);
    Route::post('banner', [BannerController::class,'store']);

    Route::get('/car', [CarController::class, 'index'])->name('car.index');
    Route::get('/car-create', [CarController::class, 'create'])->name('car.create');
    Route::post('/car-store', [CarController::class, 'store'])->name('car.store');
    Route::get('/car-edit/{car}', [CarController::class, 'edit'])->name('car.edit');
    Route::put('/car-update/{id}', [CarController::class, 'update'])->name('car.update');
    Route::delete('/car-delete/{car}', [CarController::class, 'destroy'])->name('car.destroy');
});
