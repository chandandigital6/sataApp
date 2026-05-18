<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\TriggersPublicCacheRefresh;
use App\Http\Controllers\Controller;
use App\Models\Admin\FullDetail;
use Illuminate\Http\Request;

class FulDetailController extends Controller
{
    use TriggersPublicCacheRefresh;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data =FullDetail::first();
//        dd($data);
        return view('admin.fulldetail.index',compact('data'));    }



    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $request->validate([
            'fullDetail' => 'required',
        ]);
        $fullDetail = FullDetail::first();
        if ($fullDetail == null) {
            $fullDetail = new FullDetail();
        }

        $fullDetail->fullDetail = $request->fullDetail;
        $fullDetail->save();
        $this->refreshPublicCacheHomeOnly();

        return redirect()->route('admin.fullDetail.index', compact('fullDetail'))->with('success', "Fulldata Result Update");
    }

}
