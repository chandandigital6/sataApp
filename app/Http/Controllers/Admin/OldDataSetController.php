<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\TriggersPublicCacheRefresh;
use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use App\Models\Admin\Result;
use App\Services\admin\oldService;
use Carbon\Carbon;
use http\Client\Curl\User;
use Illuminate\Http\Request;

class OldDataSetController extends Controller
{
    use TriggersPublicCacheRefresh;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $categories=Category::all();

        $results = [];

        if ($request->has('game') && $request->has('month') && $request->has('year')){
            for ($i=1; $i<= 31; $i++){
                $day = $i;
                if($i<10){
                    $day = "0".$i;
                }
                $date = $day.'-'.$request->month.'-'.$request->year;
                $result = Result::whereCategoryId($request->game)
                    ->whereDate('created_at', $request->year.'-'.$request->month.'-'.$day)
                    ->first();
                $results[$i] =[
                    'date' => $date,
                    'result'=>optional($result)->result,
                    'result_id'=>optional($result)->id,
                    'game_id'=> $request->game
                ];
            }
        }

        return view('admin.olddataset.create',compact('categories', 'results'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$result=null)
    {
        if ($result) {
            $results = Result::find($result);
            $results->result = $request->result;
            $results->save();
            $this->refreshPublicCacheForCategory((int) $results->category_id);
        }
        else{
            $result = new Result();
            $result->category_id = $request->game_id;
            $result->result = $request->result;
            $result->created_at = Carbon::parse($request->date);
            $result->updated_at = Carbon::parse($request->date);
            $result->save();
            $this->refreshPublicCacheForCategory((int) $result->category_id);
        }

        return redirect()->route('admin.data.create')->with('success','old date data added successfully');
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
