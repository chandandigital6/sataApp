<?php

namespace App\Models\Admin;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{

    use HasFactory, SoftDeletes;
    protected $guarded = [];

    public function results()
    {
        return $this->hasMany(Result::class);
    }
    public function setTimeAttribute($time)
    {
        $carbonTime = Carbon::createFromFormat('H:i a',$time);
        $formattedTime = $carbonTime->format('H:i:s');

        $this->attributes['time'] = $formattedTime;

    }

    public function getTimeAttribute($time)
    {
        $carbonTime = Carbon::createFromFormat('H:i:s',$time);
        return $carbonTime->format('h:i a');
    }


    public function todayResult()
    {
        // return $this->results()->whereDate('created_at', today())->first();
         return $this->results
        ->whereBetween('created_at', [
            now()->startOfDay(),
            now()->endOfDay()
        ])
        ->first();
    }

    public function lastDayResult()
    {
        // return $this->results()->whereDate('created_at', today()->subDay())->first();
        return $this->results
        ->whereBetween('created_at', [
            now()->subDay()->startOfDay(),
            now()->subDay()->endOfDay()
        ])
        ->first();
    }

    public function resultByDate($date)
    {
        return $this->results()->whereDate('created_at', $date)->first();
    }
    public function latestResult(){
        // return $this->results()->whereDate('created_at',today() )->first();
        return $this->results
        ->sortByDesc('created_at')
        ->first();
    }



}
