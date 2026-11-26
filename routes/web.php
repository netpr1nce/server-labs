<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contacts', function () {
    $contacts = [
        ['type' => 'Телефон', 'value' => '+7 (999) 666-88-67'],
        ['type' => 'Email',   'value' => 'gfasdf@tutamail.com'],
        ['type' => 'Адрес',   'value' => 'г. Москва, ул. Первомайская, д. 11'],
    ];

    return view('contacts', ['contacts' => $contacts]);
});