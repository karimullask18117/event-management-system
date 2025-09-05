<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\AttendeeController;
use Illuminate\Support\Facades\Route;

Route::post('/events', [EventController::class, 'store']);
Route::get('/events', [EventController::class, 'index']);
Route::post('/events/{event}/register', [AttendeeController::class, 'store']);
Route::get('/events/{event}/attendees', [AttendeeController::class, 'index']);
