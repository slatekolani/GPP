<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('Pages.home');
});
Route::prefix('GPP')->group(function (){
   Route::get('home', [App\Http\Controllers\GPPController::class, 'home'])->name('home');
   Route::get('about', [App\Http\Controllers\GPPController::class, 'about'])->name('about');
   Route::get('work', [App\Http\Controllers\GPPController::class, 'work'])->name('work');
   Route::get('opportunities', [App\Http\Controllers\GPPController::class, 'opportunities'])->name('opportunities');
   Route::get('donate', [App\Http\Controllers\GPPController::class, 'donate'])->name('donate');
   Route::get('contact', [App\Http\Controllers\GPPController::class, 'contact'])->name('contact');
   Route::get('ourStory', [App\Http\Controllers\GPPController::class, 'ourStory'])->name('ourStory');
   Route::get('mission_vision', [App\Http\Controllers\GPPController::class, 'mission_vision'])->name('mission_vision');
   Route::get('ourTeam', [App\Http\Controllers\GPPController::class, 'ourTeam'])->name('ourTeam');
   Route::get('gallery', [App\Http\Controllers\GPPController::class, 'gallery'])->name('gallery');

});
