<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;

Route :: get('/portal', [Coursecontroller :: class, 'index']);


Route::get('/', function () {
    return view('welcome');
});
