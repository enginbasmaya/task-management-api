<?php

use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\File;

Route::get('/', function () {
    $markdown = File::get(base_path('README.md'));
    return view('welcome', compact('markdown'));
});
