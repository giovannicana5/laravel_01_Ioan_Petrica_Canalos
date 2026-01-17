<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $title = 'Cinema';
    return view('welcome', ['titolo' => $title]);
});
Route::get('/Pagina-1', function() {
    $film = [['name' => 'Primavera', 'year' => 2025], ['name' => 'Titanic', 'year' => 1997], ['name' => 'Matrix', 'year' => 1999], ['name' => 'Interstellar', 'year' => 2014]];
    return view('Pagina-1', ['movie' => $film]);
});
Route::get('/Pagina-2', function() {
    return view('Pagina-2');
});