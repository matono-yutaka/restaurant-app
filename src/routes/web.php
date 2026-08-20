<?php

use App\Http\Controllers\RestaurantController;

Route::get('/restaurants', [RestaurantController::class, 'index'])->name('restaurants.index');

Route::get('/nearby', [RestaurantController::class, 'nearby'])->name('restaurants.nearby');

Route::get('/nearby/db', [RestaurantController::class, 'nearbyDataBase'])->name('restaurants.nearby_db');
