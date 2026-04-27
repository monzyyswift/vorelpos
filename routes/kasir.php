<?php

use App\Http\Controllers\Kasir\KasirController;
use App\Livewire\Pages\BarcodeTester;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Kasir Routes - vorelpos
|--------------------------------------------------------------------------
*/

Route::get('/', [KasirController::class, 'index'])->name('pos');
Route::get('/barcode-tester', BarcodeTester::class)->name('barcode-tester');