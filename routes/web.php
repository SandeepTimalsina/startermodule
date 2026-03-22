<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('frontend.index', ['title' => 'Sandeep Timalsina - Backend Developer Portfolio']);
})->name('index');


require __DIR__.'/backend.php';
