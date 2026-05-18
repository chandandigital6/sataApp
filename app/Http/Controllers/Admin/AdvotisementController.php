<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\TriggersPublicCacheRefresh;
use App\Http\Controllers\Controller;
use App\Models\Admin\Advotisement;
use Illuminate\Http\Request;

class AdvotisementController extends Controller
{
    use TriggersPublicCacheRefresh;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = Advotisement::first();
//        dd($data);
        return view('admin.advotisement.index',compact('data'));
    }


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
            'advotisement' => 'required',
        ]);
        $advotisement = Advotisement::first();
        if ($advotisement == null) {
            $advotisement = new Advotisement();
        }

        $advotisement->advotisement = $request->advotisement;
        $advotisement->save();
        $this->refreshPublicCacheHomeOnly();

        return redirect()->route('admin.advotisement.index', compact('advotisement'))->with('success', "Advotisement Result Update");

    }

}
