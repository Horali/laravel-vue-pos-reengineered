<?php

use Illuminate\Support\Facades\Route;

// The Vue app handles every page; the API lives under /api.
Route::view('/{any?}', 'app')->where('any', '^(?!api).*$');
