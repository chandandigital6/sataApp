<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Record\RecordChartController;

Route::get('/records/{slug}', [RecordChartController::class,'record'])
     ->name("game.record");

Route::get('/year-records/{category}/{year}',[RecordChartController::class,'yearRecord'])->name("game.year-record");
