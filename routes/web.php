<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/service', function () {
    return view('service.index');
})->name('service.index');

Route::get('/service/{slug}', function () {
    return view('service.show');
})->name('service.show');

Route::get('/works', function () {
    return view('works.index');
})->name('works.index');

Route::get('/works/{slug}', function () {
    return view('works.show');
})->name('works.show');

Route::get('/blog', function () {
    return view('blog.index');
})->name('blog.index');

Route::get('/blog/{slug}', function () {
    return view('blog.show');
})->name('blog.show');
