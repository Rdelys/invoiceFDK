<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/devis', function () {
    return view('devis');
})->name('devis');

Route::get('/facture', function () {
    return view('facture');
})->name('facture');

Route::get('/mailsRecu', function () {
    return view('mailsRecu');
})->name('mailsRecu');

Route::get('/mailsEnvoye', function () {
    return view('mailsEnvoye');
})->name('mailsEnvoye');

Route::get('/configMails', function () {
    return view('configMails');
})->name('configMails');