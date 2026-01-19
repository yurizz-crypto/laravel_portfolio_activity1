<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    $name = 'Yuri Donato Salise';
    $course = 'Bachelor of Science in Information Technology';
    $university = 'Central Minadanao University';

    return view('about',
        [
            'name' => $name,
            'course' => $course,
            'university' => $university
        ]
    );
})->name('about');

Route::get('/projects', function () {
    $projects = [
        [ 'title' => 'Aura Track', 'description' => 'My biggest flutter project, an android app that tracks habits interactively.'],
        [ 'title' => 'CISC V-Hub', 'description' => 'I handle Module 5 [Frontend]. Desktop application for CISC students to access their grades and other information.'],
        [ 'title' => 'Thrifty', 'description' => 'An android app made using Android Studio that helps users track their expenses and manage their budget effectively.'],
    ]; 

    return view('projects', ['projects' => $projects]);
})->name('projects');


Route::get('/contact', function () {
    $email = 's.salise.yuri@cmu.edu.ph';
    $phone = '+63912 734 1648';

    return view('contact',
        [
            'email' => $email,
            'phone' => $phone
        ]
    );
})->name('contact');