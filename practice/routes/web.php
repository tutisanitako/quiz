<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\YourController;
use App\Http\Controllers\GreetingController;


Route::get('/', function () {
    return view('welcome');
});


// Simple GET route returning text
Route::get('/test1', function () {
    return "Hello Laravel!!!";
});

// Optional parameter
Route::get('/user/{id?}', function ($id = 0) {
    return 'User '.$id;
});

// Redirect
Route::redirect('/test2', '/test1');

// Returning a view with data
Route::view('/home', 'home', ['name'=>"GAU", 'lastname'=>"GAUDZE"]);

// Using a controller
Route::get('/test_1', [YourController::class, 'func_1']);


Route::get('/greeting', [GreetingController::class, 'showForm'])->name('greeting.form');
Route::post('/greeting', [GreetingController::class, 'saveGreeting'])->name('greeting.save');


