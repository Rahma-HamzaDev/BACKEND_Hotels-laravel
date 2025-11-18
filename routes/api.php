<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChambreController;
use App\Http\Controllers\CommentaireController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\OffreController;
use App\Http\Controllers\ReservationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::group([
    'middleware' => 'api',
    'prefix' => 'users'
    ], function ($router) {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refreshToken', [AuthController::class, 'refresh']);
    Route::get('/user-profile', [AuthController::class, 'userProfile']);


    });

    Route::get('/hotels', [HotelController::class, 'index']);
    Route::get('/hotels/filter', [HotelController::class, 'filter']);
    Route::get('/hotels/{id}', [HotelController::class, 'show']);


    Route::get('/chambres', [ChambreController::class, 'index']);
    Route::get('/chambres/filter', [ChambreController::class, 'filter']);
    Route::get('/chambres/{id}', [ChambreController::class, 'show']);



    route::group(['middleware' => ['auth:api']], function () {
        //Route::get('users/verify-email', [AuthController::class, 'verifyEmail'])->name('verify.email');
        Route::get('/users', [AuthController::class, 'getAllUsers']);
        Route::post('/users', [AuthController::class, 'addClient']);
        Route::put('/users/{id}', [AuthController::class, 'updateClient']);
        Route::delete('/users/{id}', [AuthController::class, 'deleteClient']);
        Route::get('/users/{id}', [AuthController::class, 'show']);
        Route::get('/auth/user', [AuthController::class, 'getAuthenticatedUser']);

           // Routes pour les hôtels
    Route::post('/hotels', [HotelController::class, 'store']);
    Route::put('/hotels/{id}', [HotelController::class, 'update']);
    Route::delete('/hotels/{id}', [HotelController::class, 'destroy']);
    Route::get('/hotel-by-id/{id}', [HotelController::class, 'getHotelById']);
    Route::get('/hotels/{id}/chambres', [HotelController::class, 'getChambresByHotelId']);





    // Routes pour les chambres
    Route::post('/chambres', [ChambreController::class, 'store']);
    Route::put('/chambres/{id}', [ChambreController::class, 'update']);
    Route::delete('/chambres/{id}', [ChambreController::class, 'destroy']);

    // Routes pour les réservations
    Route::get('/reservations', [ReservationController::class, 'index']);

    Route::get('/reservations/{id}', [ReservationController::class, 'show']);
    Route::post('/reservations', [ReservationController::class, 'store']);
    Route::post('/reservations/{id}/confirmer', [ReservationController::class, 'confirmer']);
    Route::post('/reservations/{id}/annuler', [ReservationController::class, 'annuler']);
    Route::get('/reservations/user/{userId}', [ReservationController::class, 'reservationsByUser']);
    // Route::get('/reservations/check-availability', [ReservationController::class, 'checkAvailability']);
    Route::get('/statistics', [ReservationController::class, 'getStatistics']);
    Route::delete('/reservations/{id}', [ReservationController::class, 'destroy']);


    // Routes pour les commentaires
    Route::get('/commentaires', [CommentaireController::class, 'index']);
    Route::post('/commentaires', [CommentaireController::class, 'store']);
    Route::get('/commentaires/{id}', [CommentaireController::class, 'show']);
    Route::put('/commentaires/{id}', [CommentaireController::class, 'update']);
    Route::delete('/commentaires/{id}', [CommentaireController::class, 'destroy']);
    Route::put('/commentaires/{id}/confirmer', [CommentaireController::class, 'confirmerCommentaire']);
    Route::put('/commentaires/{id}/rejeter', [CommentaireController::class, 'rejeterCommentaire']);


    // Routes pour les offres
    Route::get('/offres', [OffreController::class, 'index']);
    Route::post('/offres', [OffreController::class, 'store']);
    Route::get('/offres/{id}', [OffreController::class, 'show']);
    Route::put('/offres/{id}', [OffreController::class, 'update']);
    Route::delete('/offres/{id}', [OffreController::class, 'destroy']);
    Route::get('offres/hotel/{hotelId}', [OffreController::class, 'getOfferForHotel']);
    Route::get('/hotels/{id}/has-offer', [OffreController::class, 'hasOffer']);

    
    
    });




Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
