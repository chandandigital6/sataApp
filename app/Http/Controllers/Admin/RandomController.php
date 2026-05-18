<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\TriggersPublicCacheRefresh;
use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use App\Models\Admin\Result;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

class RandomController extends Controller
{
    use TriggersPublicCacheRefresh;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories=Category::all();
        return view('admin.random.index',compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
//        dd($request->all());
        //1. get game_id, start, end
        $start=$request->start;
        $end=$request->end;
        // 2. get periods from start to end date
        $period = CarbonPeriod::between($start, $end);
        // 3. loop all dates =>
      foreach ($period->toArray() as $date){
          if (Result::whereCategoryId($request->game_id)->whereDate('created_at', $date)->exists()) continue;
          if (Carbon::parse($date)->endOfMonth()->eq($date)) continue;

          $result  = new Result;
          $result->category_id = $request->game;
          $result->result = rand(1, 99);
          $result->created_at = Carbon::parse($date);
          $result->updated_at = Carbon::parse($date);
          $result->save();
      }
        $categoryId = (int) ($request->game ?? $request->game_id ?? 0);
        $this->refreshPublicCacheForCategory($categoryId);

        return back()->with('success',"data add successfully add");

            //cond: 1. check if result already exist with date and game_id
            // cond: 2 check if date is last date of month
                // 3.1 object of result
                // 3.2 add game id
                // 3.3 rand number to result
                // 3.4 create_at and update_at on curren loop date
                // 3.5 save

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
