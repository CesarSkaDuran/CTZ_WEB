<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpresaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('empresa', 'App\Http\Controllers\EmpresaController@Index')->name('empresa-form');
Route::get('independiente', 'App\Http\Controllers\IndependienteController@Index')->name('independiente-form');

Route::post('contact', 'App\Http\Controllers\MailController@Store')->name('contact');

Route::get('/', function () {
    return view('landing');
});