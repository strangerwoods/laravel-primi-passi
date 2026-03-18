<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
	$text = 'Hello World';

    return view('home', compact('text'));
});

Route::get('/welcome', function () {
	return view('welcome');
})->name('welcome');
