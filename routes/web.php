<?php
use App\Http\Controllers\JobPostingController;
use Illuminate\Support\Facades\Route;

//Route::get('/', function () {return view('welcome');});
Route::get('/', [JobPostingController::class, 'DisplayJob']);
Route::post('/jobs/apply', [JobPostingController::class, 'store'])->name('jobs.apply');