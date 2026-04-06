<?php

use App\Models\Voyage;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoyageController;
use App\Http\Controllers\CartController;

// Home Page
Route::get('/', function () {
    $voyages = Voyage::take(6)->get();
    return view('welcome', compact('voyages'));
})->name('welcome');

// Voyage Search Logic
Route::get('/rechercher', [VoyageController::class, 'formRecherche'])->name('voyage.form');
Route::get('/rechercher/resultats', [VoyageController::class, 'resultatRecherche'])->name('voyage.search');

// Cart Management
Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

// Checkout Process
Route::get('/checkout/passagers', [CartController::class, 'showVoyageurs'])->name('checkout.info');
Route::post('/checkout/store', [CartController::class, 'storeCommande'])->name('checkout.store');
Route::get('/checkout/success/{id}', [CartController::class, 'success'])->name('checkout.success');