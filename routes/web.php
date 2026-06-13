<?php

use Illuminate\Support\Facades\Route;

// Home
Route::view('/', 'pages.home')->name('home');

// Main pages
Route::view('/about', 'pages.about')->name('about');
Route::view('/programs', 'pages.programs')->name('programs');
Route::view('/programs/fellowship-worship', 'pages.program-detail')->name('programs.detail');
Route::view('/impact', 'pages.impact')->name('impact');
Route::view('/stories', 'pages.stories')->name('stories');
Route::view('/news', 'pages.news')->name('news');
Route::view('/events', 'pages.events')->name('events');
Route::view('/volunteer', 'pages.volunteer')->name('volunteer');
Route::view('/donate', 'pages.donate')->name('donate');
Route::view('/partner', 'pages.partner')->name('partner');
Route::view('/gallery', 'pages.gallery')->name('gallery');
Route::view('/annual-reports', 'pages.annual-reports')->name('annual-reports');
Route::view('/contact', 'pages.contact')->name('contact');

require __DIR__.'/settings.php';
