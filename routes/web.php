<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\AuthController;


//Route::get('/', function () {
    //return view('welcome');
//});

route::get('/',[WebsiteController::class,'index']);
route::get('home',[WebsiteController::class,'index'])->name('home');
//route::get('about',[WebsiteController::class,'about'])->middleware('auth')->name('about');
route::get('about',[WebsiteController::class,'about'])->name('about');
route::get('features',[WebsiteController::class,'features'])->name('features');
route::get('pricing',[WebsiteController::class,'pricing'])->name('pricing');
route::get('contact',[WebsiteController::class,'contact'])->name('contact');
route::get('services',[WebsiteController::class,'services'])->name('services');

route::get('admin',[AuthController::class,'index']);