<?php
namespace App\Services\Record;
use App\Models\Admin\Category;
use Carbon\Carbon;
use Carbon\CarbonPeriod;


class ResultService
{
    public function TableResult($total_days = 1)
    {
        return $this->getResult($total_days, Category::all());
    }
public function tableResultById($id)
{
    $months = [
        1 => "JANUARY",
        2 => "FEBRUARY",
        3 => "MARCH",
        4 => "APRIL",
        5 => "MAY",
        6 => "JUNE",
        7 => "JULY",
        8 => "AUGUST",
        9 => "SEPTEMBER",
        10 => "OCTOBER",
        11 => "NOVEMBER",
        12 => "DECEMBER"
    ];

    $results = [];
    $datas = Category::find($id);

    foreach ($months as $monthNo => $monthText) {
        // Ensure a fresh Carbon instance for each month
        $carbon = Carbon::create(Carbon::now()->year, $monthNo, 1);

        // Get correct start and end dates for the month
        $startDate = $carbon->copy()->startOfMonth();  // Always start from day 1
        $endDate = $carbon->copy()->endOfMonth();      // Ensure correct end of month

        // Debugging check
        // dump("Month: $monthText, Start: " . $startDate->format('Y-m-d') . ", End: " . $endDate->format('Y-m-d'));

        // Generate correct date range
        $period = CarbonPeriod::create($startDate, $endDate);

        $count = 1;
        foreach ($period as $date) {
            $formattedDate = $date->format('Y-m-d');
            $singleDayResult = $datas->resultByDate($formattedDate);
            $results[$monthNo][$count] = $singleDayResult ? $singleDayResult->result : null;
            $count++;
        }
    }

    return $results;
}



     public function YearResult($id, $year)
    {
        $months = array(
            1 =>"JANUARY",
            2 => "FEBRUARY",
            3 => "MARCH",
            4 =>"APRIL",
            5 =>"MAY",
            6 =>"JUNE",
            7 =>"JULY",
            8 =>"AUGUST",
            9 =>"SEPTEMBER",
            10 =>"OCTOBER",
            11 =>"NOVEMBER",
            12 => "DECEMBER"
        );

        $results = [];

        $datas = Category::find($id);

//        $startYearDate = Carbon::now()->setYear($year)->startOfYear();
//        $endYearDate = Carbon::now()->setYear($year)->endOfYear();
//
//        $period = CarbonPeriod::between($startYearDate, $endYearDate);
        $carbon = new Carbon;
        foreach ($months as $monthNo => $monthText){
            $carbon->year($year)->months(1)->setDay(1);
            $carbon->month($monthNo);

            $to = $carbon->startOfMonth()->format('d-m-Y');
            $from = $carbon->endOfMonth()->format('d-m-Y');

            $period = CarbonPeriod::between($to, $from);

            $count=1;

            foreach ($period as $key=> $dates) {
                $formattedDate = $dates->copy()->format('Y-m-d');
                $singleDayResult = $datas->resultByDate($formattedDate);
                $results[$monthNo][$count] = $singleDayResult ? $singleDayResult->result : null;
                $count++;
//                dd($formattedDate,$singleDayResult);
            }

//            $carbon = null;

        }
        return $results;
    }
}
