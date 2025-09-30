<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RequestController;

// Main website routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/services/callcenter', [PageController::class, 'callcenter'])->name('services.callcenter');
Route::get('/services/sns', [PageController::class, 'sns'])->name('services.sns');
Route::get('/company', [PageController::class, 'company'])->name('company');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactSubmit'])->name('contact.submit');
Route::get('/news', [PageController::class, 'news'])->name('news');
Route::get('/recruit', [PageController::class, 'recruit'])->name('recruit'); 

// Request report form (public)
Route::get('/request-form', [RequestController::class, 'showForm'])->name('showForm');
Route::post('/request-form', [RequestController::class, 'submitForm'])->name('submitForm');