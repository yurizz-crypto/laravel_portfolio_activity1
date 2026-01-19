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
        [ 'title' => 'Personal Portfolio Website', 'description' => 'A website to showcase my projects and skills.'],
        [ 'title' => 'E-commerce Platform', 'description' => 'An online platform for buying and selling products.'],
        [ 'title' => 'Blog Application', 'description' => 'A web application for creating and sharing blog posts.'],
    ]; 

    return view('projects', ['projects' => $projects]);
})->name('projects');