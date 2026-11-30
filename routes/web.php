<?php

use Illuminate\Support\Facades\Route;
use PhpParser\Node\Name;

use function Pest\Laravel\get;

Route::get('/', fn () => view('welcome')); 
/* 
Route::get('/home', function() {
  return '<h1>Un pedazo de texto</h1>';
});
Route::get('/custom', function(){
  $msj2 = "Msj from server *-*";
  $data = ['msj2'=> $msj2, "age"=> 45];
  return view('custom', $data);
}); */

Route::view('/', 'welcome')->name('home');

/* Route::get('/', function(){
  return view('welcome2',['name'=>'John doe...']);
}); */

/* Route::get('/home', function(){
    return view ( 'welcome2', ['name'=>'Raul moncada'] );
}); */

/* Route::get('/casita', function(){
  $name = 'Raul';
  return view('welcome', compact('name'));
})->name('home'); */

Route::get('/', function() {
  return view('welcome', ['name'=>'John  Doe']);
});

Route::get('/home', function(){
  $name = 'Jhoncito doe';
  /* return view('custom', ['name' => $name]); */
  return view('custom', compact('name'));
});