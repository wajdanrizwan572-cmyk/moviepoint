<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\auth;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\MovieGenreController;  
use App\Http\Controllers\MovieController;

Route::get('/', function () {
    return view('welcome');
});




Route::get('/home', function () {
    return view('website.index');
});



Route::get('/about', function () {
    return view('website.about');
});



Route::get('/admin', function () {
    return view('admin.index');
});


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {       
 if(Auth::id()){
               if(Auth::User()->role == "0"){
                    return view('website.index');
               }
               else if(Auth::User()->role == "1"){
                  return view('author.index');
               }else{
                 return view('admin.index');
               }
        }
        else{
            return redirect()->back();
        }

    })->name('dashboard');
});
   


// Admin panel

// Route::get('/form', [CaseController::class,'typeform']);
// Route::post('/s', [CaseController::class,'CaseStore']);
Route::get('/form', [MovieGenreController::class,'typeform']);
Route::post('/store', [MovieGenreController::class,'store']);
Route::get('/insertmovie', [MovieController::class,'insertmovie']);
 Route::post('/moviestore', [MovieController::class,'moviestore']);


Route::get('/fetchmovies', [MovieController::class,'fetchmovies']);