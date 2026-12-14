<?php

use App\Http\Controllers\ViewerController;
use Illuminate\Support\Facades\Route;

// The pages are static shells: all data comes from the AlignMe API (config/api.php),
// called from the browser with the token stored at login.

Route::view('/', 'welcome');
Route::view('/login', 'login')->name('login');
Route::view('/register', 'register')->name('register');

Route::view('/dashboard', 'dashboard')->name('dashboard');
Route::view('/uploadfile', 'uploadfile')->name('uploadfile');
Route::view('/createproject', 'createproject')->name('createproject');
Route::view('/vote', 'vote')->name('vote');
Route::view('/force-tree', 'forcedirectedtree')->name('graph');

Route::get('/project/{id}', fn (int $id) => view('project', ['projectId' => $id]))
    ->whereNumber('id')->name('project');

Route::get('/skosviewer/{fileId}', [ViewerController::class, 'show'])
    ->whereNumber('fileId')->name('skosviewer.show');
