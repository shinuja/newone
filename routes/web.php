<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\regcontroller;
use App\Http\Controllers\joincontroller;
use App\Http\Controllers\filecontroller;
use App\Http\Controllers\ajcontroler;
use App\Http\Controllers\hashcontroller;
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

Route::get('/', function () {
    return view('welcome');
});

// without using controllers
Route::get('newone',function(){
    return view('newone');
});


// with using controllers
Route::get('form',[regcontroller:: class,'view']);
Route::post('view',[regcontroller:: class,'add']);
// to view
Route::get('vieww',[regcontroller:: class,'fview'])->name('fview');
Route::get('fedit/{id}',[regcontroller::class,'fedit']);
Route::post('feditt/{id}',[regcontroller::class,'feditt']);
Route::get('fdelete/{id}',[regcontroller::class,'fdelete']);

//join
Route::get('jreg',[joincontroller:: class,'index']);
Route::post('add',[joincontroller:: class,'jadd']);
Route::get('jview',[joincontroller:: class,'jview']);
Route::get('jedit/{id}',[joincontroller:: class,'jedit']);
Route::post('jeditt/{id}',[joincontroller:: class,'jeditt']);
Route::get('jdelete/{id}',[joincontroller::class,'jdelete']);

// file
Route::get('filereg',[filecontroller:: class,'index']);
Route::post('fileadd',[filecontroller:: class,'fladdd']);
Route::get('fileview',[filecontroller:: class,'flview']);
Route::get('filedlt/{id}',[filecontroller:: class,'fldelete']);

Route::get('filedit/{id}',[filecontroller:: class,'fledit']);
Route::post('fileditt/{id}',[filecontroller:: class,'fleditt']);

// ajax
Route::get('',[ajcontroler::class,'index']);
Route::post('ajadd',[ajcontroler::class,'ajadd']);
Route::get('ajview',[ajcontroler::class,'ajview']);
Route::get('ajvieww',[ajcontroler::class,'ajvieww']);
Route::get('ajedit/{id}',[ajcontroler::class,'ajedit']);
Route::post('ajeditt/{id}',[ajcontroler::class,'ajeditt']);
Route::get('ajdlt/{id}',[ajcontroler::class,'ajdelete']);

// hash and session
Route::get("hashreg",[hashcontroller::class,'index']);
Route::post("haddd",[hashcontroller::class,'haddd']);
Route::get("hashlog",[hashcontroller::class,'index2']);
Route::post("hloggg",[hashcontroller::class,'hloggg']);
Route::get("hashhome",[hashcontroller::class,'hhome']);
