<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::welcome');
Route::livewire('/products/{category}', 'pages::products');
Route::livewire('/product/{id}', 'pages::product-detail');
Route::livewire('/cart', 'pages::shopping-cart');