<?php

use App\Http\Controllers\PemainController;
use App\Http\Controllers\Api\AstrapayController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/getPemain', [PemainController::class, 'getPemain'])->name('pemain.getPemain.api');
Route::post('/pemain/detail', [PemainController::class, 'pemainDetailData'])->name('pemain.detail.api');
Route::put('/pemain/updateJson/{id}', [PemainController::class, 'updatePemainJson'])->name('pemain.update.api');
Route::get('/getPemainEvent', [PemainController::class, 'getPemainEvent'])->name('pemain.getPemainEvent.api');
Route::post('/additional/pdf', [AstrapayController::class, 'additionalPDF']);


// ROUTES ASTRAPAY
Route::post('/create-rsa', [AstrapayController::class, 'createRSA']);
Route::post('/create-access-b2b', [AstrapayController::class, 'createAccessTokenB2B']);
Route::post('/create/payment-h2h', [AstrapayController::class, 'createPaymentH2H']);
Route::post('/status/payment-h2h', [AstrapayController::class, 'statusPaymentH2H']);

// ROUTES MY API FOR ASTRAPAY CALL BACK API
Route::post('/snap/v1.0/access-token/b2b', [AstrapayController::class, 'accessToken']);
Route::post('/snap/v1.0/debit/notify', [AstrapayController::class, 'notify']);

// LIVE ROUTES MY API FOR ASTRAPAY CALL BACK API
Route::post('/billing/snap/v1.0/access-token/b2b', [AstrapayController::class, 'accessToken']);
Route::post('/billing/snap/v1.0/debit/notify', [AstrapayController::class, 'notify']);
