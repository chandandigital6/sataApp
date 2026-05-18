<?php

namespace App\Providers;

use App\Models\Admin\Advotisement;
use App\Models\Admin\Advice;
use App\Models\Admin\Advotise;
use App\Models\Admin\Category;
use App\Models\Admin\FullDetail;
use App\Models\Admin\Result;
use App\Models\Admin\TopAdvotisement;
use App\Observers\PublicFrontCacheObserver;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // dd(config()->all());

        $observer = PublicFrontCacheObserver::class;
        Category::observe($observer);
        Result::observe($observer);
        Advice::observe($observer);
        Advotisement::observe($observer);
        Advotise::observe($observer);
        FullDetail::observe($observer);
        TopAdvotisement::observe($observer);

        $games = [];
        $games = Category::all();

        $years = [];

        foreach ($games as $game){
            $carbon = Carbon::now();
            for($i=0; $i<=2; $i++){
              if ($i!=0){
                  $carbon->subYear(1);
              }
                $years[$game->id][0] = $game->title;
                $years[$game->id][] = $carbon->year;
            }
        }

        View::share('games', $games);
        View::share('years', $years);
    }



}
