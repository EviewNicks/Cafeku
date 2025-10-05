<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
| All routes here will be prefixed with /api automatically
| CSRF protection is NOT active for these routes
|
*/

// Public Menu API - Get all products
Route::get('/menu', [MenuController::class, 'index']);

// Products API Resource - CRUD operations
// GET    /api/products         -> index (list all)
// GET    /api/products/{id}    -> show (get one)
// POST   /api/products         -> store (create)
// PUT    /api/products/{id}    -> update (update)
// DELETE /api/products/{id}    -> destroy (delete)
Route::apiResource('products', ProductController::class);
