<?php

namespace App\Services;

use App\Models\Admin\Category;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class ResultTableService
{
    public function tableResult($total_days = 4)
    {
        $to = today()->endOfDay()->format('d-m-Y');
        $from = today()->subDay($total_days)->format('d-m-Y');

        $period = CarbonPeriod::between($from, $to);

        $result = [];

        foreach ($period as $dates){
             $games =Category::all();

             foreach ($games as $game){

                 $formattedDate = $dates->format('Y-m-d');

                 $singleDayResult = $game->resultByDate($formattedDate);

                 $result[$formattedDate][] = [
                        'title' => $game->title,
                        'result' => $singleDayResult ? $singleDayResult->result : null,
                 ];
             }
        }

        return $result;
    }

    public function newTableResult($total_days = 1)
    {
        $to = today()->endOfDay()->format('d-m-Y');
//        $from = today()->subMonth($total_days)->format('d-m-Y');
        $from = carbon::now()->startOfMonth('d-m-Y');

        $period = CarbonPeriod::between($from, $to);

        $results = [];

        $games =Category::all()->take(4);


        $results[0][] = "Date";

        foreach ($games as $game){
            $results[0][] = $game->title;
        }

        $count = 1;

        foreach ($period as $dates){
            $formattedDate = $dates->format('Y-m-d');
            $results[$count][0] = $formattedDate;
            foreach ($games as $game){
                $singleDayResult = $game->resultByDate($formattedDate);

                $results[$count][] = $singleDayResult ? $singleDayResult->result : null;
            }
            $count++;
        }
        return $results;
    }
    public function preTableResult($total_days = 1)
    {
        {
            $start = new Carbon('first day of last month');
            $end = new Carbon('last day of last month');

            $period = CarbonPeriod::between($start,$end);
//dd($period->toArray());
            $results = [];
            $games = Category::all();


            $results[0][] = "Date";

            foreach ($games as $game) {
                $results[0][] = $game->title;
            }

            $count = 1;

            foreach ($period as $dates) {
                $formattedDate = $dates->format('Y-m-d');
                $results[$count][0] = $formattedDate;
                foreach ($games as $game) {
                    $singleDayResult = $game->resultByDate($formattedDate);

                    $results[$count][] = $singleDayResult ? $singleDayResult->result : null;
                }
                $count++;
            }

            return $results;

        }
    }
    public function preLastTableResult($total_days = 1)
    {
//            $dateS = Carbon::now()->subMonth(3);
        $to = carbon::now()->subMonth(2)->endOfMonth();
//        $from = today()->subMonth($total_days)->format('d-m-Y');
        $from = carbon::now()->subMonth(2)->startOfMonth('d-m-Y');
        $period = CarbonPeriod::between($from,$to);

            $results = [];
            $games = Category::all();


            $results[0][] = "Date";

            foreach ($games as $game) {
                $results[0][] = $game->title;
            }

            $count = 1;

            foreach ($period as $dates) {
                $formattedDate = $dates->format('Y-m-d');
                $results[$count][0] = $formattedDate;
                foreach ($games as $game) {
                    $singleDayResult = $game->resultByDate($formattedDate);

                    $results[$count][] = $singleDayResult ? $singleDayResult->result : null;
                }
                $count++;
            }

            return $results;

        }
}
