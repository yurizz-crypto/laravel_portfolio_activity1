<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    $name = 'Yuri Donato Salise';
    $course = 'Bachelor of Science in Information Technology';
    $university = 'Central Minadanao University';


    return view('about', compact('name', 'course', 'university'));
});