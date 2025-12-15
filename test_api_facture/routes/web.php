<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/factures', function () {
    return view('invoices.index');
})->name('invoices.index');

Route::get('/factures/creer', function () {
    return view('invoices.create');
})->name('invoices.create');

Route::get('/paiements', function () {
    return view('payments.index');
})->name('payments.index');

Route::get('/ecoles', function () {
    return view('schools.index');
})->name('schools.index');
