<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{AdvotisementController,
    AdvotiseController,
    DashboardController,
    CategoryController,
    ImpotController,
    ResultController,
    UserController,
    OldResultController,
    OldDataSetController,
    FulDetailController,
    AdviceController,
    RandomController,
    TopAdvotisementController
};



Route::group([
    'prefix'=>'admin',
    'as'=> 'admin.',
    'middleware'    => ['auth']
], function () {
    Route::get('/dashboard',[DashboardController::class,'dashboard'])->name('dashboard');  // admin.dashboard

    //============== category CRUD ==========//
    Route::post("/category/update-order", [CategoryController::class, 'updateOrder']);
    Route::resource("/category", CategoryController::class);

    // result
    Route::get('/result', [ResultController::class, 'index'])->name('result.index');
    Route::put('/result', [ResultController::class, 'update'])->name('result.update');

    //user
    Route::resource("/user", UserController::class);
    Route::get('/old-Results/{category}',[OldResultController::class,'index'])->name('old-result.index');

    //adv
    Route::get('/advotisement', [AdvotisementController::class, 'index'])->name('advotisement.index');
    Route::put('/advotisement', [AdvotisementController::class, 'update'])->name('advotisement.update');
    
    Route::get('/advotise', [AdvotiseController::class, 'index'])->name('advotise.index');
    Route::put('/advotise', [AdvotiseController::class, 'update'])->name('advotise.update');
    
     Route::get('/advice', [AdviceController::class, 'index'])->name('advice.index');
    Route::put('/advice', [AdviceController::class, 'update'])->name('advice.update');
    //fulldata
    Route::get('/fullDetail', [FulDetailController::class, 'index'])->name('fullDetail.index');
    Route::put('/fullDetail', [FulDetailController::class, 'update'])->name('fullDetail.update');

    //import
    Route::get('upload', [impotController::class,'index'])->name('upload.index');
    Route::post('upload', [impotController::class,'store'])->name('upload.store');

    //olddataset
    Route::get('set-old/create',[OldDataSetController::class,'create'])->name('data.create');
    Route::put('set-old/{result?}',[OldDataSetController::class,'update'])->name('update-old-result');
     Route::post('/image_upload', [TopAdvotisementController::class, 'upload'])->name('top.upload');
        //random data
    Route::get('create-random',[RandomController::class,'index'])->name('random.index');
    Route::post('create-random',[RandomController::class,'create'])->name('random.create');
      //adv
    Route::get('/top_model', [TopAdvotisementController::class, 'index'])->name('top_advotisement.index');
    Route::put('/top_model', [TopAdvotisementController::class, 'update'])->name('top_advotisement.update');
});
