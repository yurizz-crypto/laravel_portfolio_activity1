<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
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
        [ 'title' => 'Project 1', 'description' => 'A website to showcase my projects and skills.'],
        [ 'title' => 'Project 2', 'description' => 'An online platform for buying and selling products.'],
        [ 'title' => 'Project 3', 'description' => 'A web application for creating and sharing blog posts.'],
    ]; 

    return view('projects', ['projects' => $projects]);
})->name('projects');


Route::get('/contact', function () {
    $email = 's.salise.yuri@cmu.edu.ph';
    $phone = '+63 9127341648';

    return view('contact',
        [
            'email' => $email,
            'phone' => $phone
        ]
    );
})->name('contact');