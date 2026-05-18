<?php

namespace App\Services\admin;

use App\Models\Admin\Category;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class oldService
{
    public function allResult()
    {
        return $this->getResult(Category::all());
    }
    public function oldmonth($id)
    {
        $months = array(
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
        );

        $results = [];
    }
}
