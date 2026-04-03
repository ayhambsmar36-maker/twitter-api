<?php

use App\Http\Controllers\Authetication;
use App\Http\Controllers\IdeaController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Routing\RouteGroup;
use Illuminate\Support\Facades\Route;
Route::get('/',[IdeaController::class,"index"]);
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/user/register',[Authetication::class,"register"]);
Route::post('/user/login',[Authetication::class,"login"]);

Route::apiResource('idea',IdeaController::class)->middleware('auth:sanctum');
/******************************************************* users profile             *************************************************************** */
Route::prefix('/user')->as("user")->middleware('auth:sanctum')->group(function(){
Route::get('/profile/{id}',[UserController::class,"profile"]);
});
