<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduitsController;
use App\Http\Controllers\AuthenController;
use App\Http\Controllers\DashController;
use App\Http\Controllers\AchatController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware('auth')->group(function () {
    Route::get('/pharmacy/produits', [ProduitsController::class, 'index'])->name('produits.afficher');
    Route::get('/pharmacy/produits/create', [ProduitsController::class, 'create'])->name('produits.ajouter');
    Route::post('/pharmacy/produits', [ProduitsController::class, 'store'])->name('produits.store');
    Route::get('/pharmacy/produits/{id}/edit', [ProduitsController::class, 'edit'])->name('produits.modifier');
    Route::put('/pharmacy/produits/{id}', [ProduitsController::class, 'update'])->name('produits.update');
    Route::delete('/pharmacy/produits/{id}', [ProduitsController::class, 'destroy'])->name('produits.supprimer');
});
Route::get('produits/{produit}/confirm-delete', [ProduitsController::class, 'confirmDelete'])->name('produits.confirmDelete');
Route::delete('produits/{produit}', [ProduitsController::class, 'destroy'])->name('produits.supprimer');


// Authentication routes
Route::get('/pharmacy/login', [AuthenController::class, 'showLogin'])->name('login');
Route::post('/pharmacy/login', [AuthenController::class, 'login']);
Route::get('/pharmacy/register', [AuthenController::class, 'showRegister'])->name('register');
Route::post('/pharmacy/register', [AuthenController::class, 'register']);
Route::post('/pharmacy/logout', [AuthenController::class, 'logout'])->name('logout');

// Dashboard route
Route::get('/pharmacy', [DashController::class, 'index'])->name('dashboard.afficher');

// Achat routes
Route::middleware('auth')->group(function () {
    Route::get('/pharmacy/achats', [AchatController::class, 'index'])->name('achats.afficher');
    Route::get('/pharmacy/achats/create/{id_produit?}', [AchatController::class, 'create'])->name('achats.ajouter');
    Route::post('/pharmacy/achats', [AchatController::class, 'store'])->name('achats.store');
});

// User management routes
Route::middleware('auth')->group(function () {
    Route::get('/pharmacy/users', [UserController::class, 'index'])->name('users.afficher');
    Route::get('/pharmacy/users/create', [UserController::class, 'create'])->name('users.ajouter');
    Route::post('/pharmacy/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/pharmacy/users/{id}/edit', [UserController::class, 'edit'])->name('users.modifier');
    Route::put('/pharmacy/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/pharmacy/users/{id}', [UserController::class, 'destroy'])->name('users.supprimer');
});
Route::get('users/{user}/confirm-delete', [UserController::class, 'confirmDelete'])->name('users.confirmDelete');
Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.supprimer');