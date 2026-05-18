<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\ResultApi;
use App\Models\Admin\Result;
use App\Models\Admin\Category;
use App\Support\PublicFrontCacheRefreshRegistry;
use Illuminate\Console\Command;

class ResultsFromRecord extends Command
{
    protected $signature = 'sync:results';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync game results for today and yesterday.';

    public function handle()
    {
        // Get today's and yesterday's dates
        $today = Carbon::now()->format('Y-m-d');
        $yesterday = Carbon::yesterday()->format('Y-m-d');
       
        // Fetch data for today and yesterday from the first database
        $todayResults = ResultApi::whereDate('date', $today)->get();

        $yesterdayResults = ResultApi::whereDate('date', $yesterday)->get();
       
        // Process yesterday's results
        foreach ($yesterdayResults as $yesterdayResultApi) {
            $resultDate = Carbon::parse($yesterdayResultApi->date)->format('Y-m-d');
          
            if ($resultDate === $yesterday) {
                $existingResult = Result::whereHas('category', function ($query) use ($yesterdayResultApi) {
                    $query->where('slug', $yesterdayResultApi->games->slug);
                })
                    ->whereDate('created_at', $resultDate)
                    ->first();
                 


                $category = Category::where('slug', $yesterdayResultApi->games->slug)->first();
               
                if ($category) {
                   
                    if ($existingResult && $yesterdayResultApi?->result != $existingResult?->result) {
                        $existingResult->update([
                            'category_id' => $category?->id,
                            'result' => $yesterdayResultApi?->result,
                            'created_at' => $yesterdayResultApi->date,
                            'updated_at' =>now(),
                        ]);
                    } elseif($yesterdayResultApi?->result != $existingResult?->result) {
                        Result::create([
                            'category_id' => $category?->id,
                            'result' => $yesterdayResultApi?->result,
                            'created_at' => $yesterdayResultApi->date,
                            'updated_at' => now(),
                        ]);
                    }
                }

            }
        }

        $this->info('Previous day game results have been updated successfully.');
        // Process today's results

        foreach ($todayResults as $ResultApi) {

            $resultDate = Carbon::parse($ResultApi->date)->format('Y-m-d');


            if ($resultDate === $today) {
                $existingResult = Result::whereHas('category', function ($query) use ($ResultApi) {
                    $query->where('slug', $ResultApi->games->slug);
                })
                    ->whereDate('created_at', $resultDate)
                    ->first();

                $category = Category::where('slug', $ResultApi->games->slug)->first();
                if ($category) {
                    if ($existingResult && $ResultApi?->result != $existingResult->result) {
                        // Update the existing result   
                        $existingResult->update([
                            'category_id' => $category?->id,
                            'result' => $ResultApi?->result,
                            'created_at' =>$ResultApi?->date,
                            'updated_at' => now(),
                        ]);
                    } elseif($ResultApi?->result != $existingResult?->result) {
                        // Insert a new result
                        Result::create([
                            'category_id' => $category->id,
                            'result' => $ResultApi->result,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        }

        $this->info('Game results for today have been updated successfully.');

        PublicFrontCacheRefreshRegistry::runWarmAllNow();
    }
}
