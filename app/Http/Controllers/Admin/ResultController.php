<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\TriggersPublicCacheRefresh;
use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use App\Models\Admin\Result;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    use TriggersPublicCacheRefresh;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories = Category::orderBy('order')->get();
        return view('admin.result.index', compact('categories'));
    }


    public function update(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'result'        => 'required|max:100'
        ]);


        $category = Category::findOrFail($request->category_id);

        if ($result = $category->todayResult()){
            $result->result = $request->result;
            $result->save();
        }else{
            $category->results()->create($request->all());
        }

        $this->refreshPublicCacheForCategory((int) $category->id);

        return redirect()->route('admin.result.index')->with('success', ucwords($category->title) ." Result Update");



    }
}
