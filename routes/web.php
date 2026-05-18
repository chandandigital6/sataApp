<?php


//Route::get('/test', function (){
//
//    $service = new \App\Services\LatestResultService;
//
//    dd($service->currentResult());
//
//});

// require_once 'front.php';
// require_once 'recordChart.php';

use Illuminate\Support\Facades\Route;

Route::redirect(
    '/records/25',
    '/records/disawar-satta-king-online-result-info',
    301
);

// Route::get('/db-debug', function () {
//     return [
//         'host' => config('database.connections.mysql.host'),
//         'username' => config('database.connections.mysql.username'),
//         'password_length' => strlen(config('database.connections.mysql.password')),
//     ];
// });

// Route::get('/records/{id}', [RecordController::class, 'show']);


Route::post("/logout", function (){
   \Illuminate\Support\Facades\Auth::logout();
   return redirect()->route('home');
});
Route::get('/ads.txt', function () {
    $content = view('ads');
    return response($content, 200)
        ->header('content-Type', 'text');
});
Route::get('/sitemap.xml', function () {
    $content = view('sitemap');
    return response($content, 200)
        ->header('content-Type', 'text');
});

// require_once 'admin.php';
