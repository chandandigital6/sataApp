<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\TriggersPublicCacheRefresh;
use App\Http\Controllers\Controller;
use App\Models\Admin\Advice;
use Illuminate\Http\Request;

class AdvotiseController extends Controller
{
    use TriggersPublicCacheRefresh;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = Advice::first();
        return view('admin.advice.index',compact('data'));
    }

    public function update(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'advice' => 'required',
        ]);
        $advice = Advice::first();
        if ($advice == null) {
            $advice = new Advice();
        }
        $advice->advice = $request->advice;
        $advice->save();
        $this->refreshPublicCacheHomeOnly();

        return redirect()->route('admin.advice.index', compact('advice'))->with('success', "advice Result Update");

    }
}
