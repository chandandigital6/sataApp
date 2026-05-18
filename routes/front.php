<?php

use App\Http\Controllers\FrontController;
use App\Http\Controllers\Auth\LoginController;
use App\Services\PublicFrontCacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/', [FrontController::class, 'home'])->name('home');
Route::any('/webhook', [FrontController::class, 'webhook'])->name('webhook');

Route::get('/Chart', [FrontController::class, 'chart'])->name('chart');
Route::get('/login', [LoginController::class,'index'])->name('index');
Route::post('/logined-in', [LoginController::class,'login'])->name('login');
Route::get('/contact-us', [FrontController::class, 'contactUs'])->name('contact-us');
Route::get('/privacy-policy', [FrontController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/terms-conditions', [FrontController::class, 'termsConditions'])->name('terms-conditions');

Route::get('/cache/refresh-public', function (Request $request, PublicFrontCacheService $publicFrontCache) {
    $token = (string) config('realsatta.cache_refresh_token', '');
    if ($token === '') {
        abort(503, 'Cache refresh is not configured.');
    }
    $given = (string) $request->query('token', '');
    if (! hash_equals($token, $given)) {
        abort(403);
    }
    $publicFrontCache->warmAll();

    return response()->json(['ok' => true]);
})->name('cache.refresh-public');

