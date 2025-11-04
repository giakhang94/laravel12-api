<?php

use App\Http\Controllers\API\StudentsController;
use App\Http\Controllers\API\TestApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// First AI Route

// Route::get('/test', [TestApiController::class, 'test2'])->name(name: 'test-api');

// Route::post('/test', [TestApiController::class, 'testPost'])->name(name: 'post-test');

//students api
Route::get(uri: '/test', action: [TestApiController::class, 'test'])->name(name: 'test-api');

Route::apiResource(name: '/students', controller: StudentsController::class);