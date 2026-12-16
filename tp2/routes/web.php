<?php

use Illuminate\Support\Facades\Route;

Route::get('/students', function () {

    $tableaus = [
        ['id'=>1,'cep'=>2221,'nom'=>'imran','prenom'=>'alaoui'],
        ['id'=>2,'cep'=>2221,'nom'=>'otmane','prenom'=>'leachouri'],
        ['id'=>3,'cep'=>2221,'nom'=>'aymen','prenom'=>'bouz'],
        ['id'=>4,'cep'=>2221,'nom'=>'adame','prenom'=>'lgrib']
    ];

    return view('welcome', compact('tableaus'));

});