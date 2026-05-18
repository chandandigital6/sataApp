<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\TriggersPublicCacheRefresh;
use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use Illuminate\Http\Request;
use carbon\carbon;

class CategoryController extends Controller
{
    use TriggersPublicCacheRefresh;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories=Category::orderBy('order', "ASC")->get();
        return view('admin.category.index',compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.category.category');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'time'        => 'required'
        ]);
        $category= new Category();
        $category->title=$request->title;
        $category->time=$request->time;
        $category->order = (int) Category::count();
        $category->save();
        $this->refreshPublicCacheFull();

        return back()->with("success", "Game Created Successfully");
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Category $category)
    {
        return view('admin.category.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'title' => 'required',
            'time'        => 'required'
        ]);
        $category->update($request->all());
        $this->refreshPublicCacheFull();

        return redirect()->route('admin.category.index')->with("success", "Game updated Successfully");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Category $category)
    {
        $category->delete();
        $this->refreshPublicCacheFull();

        return redirect()->route('admin.category.index')->with('success','Game deleted');
    }

    public function updateOrder(Request $request)
    {
        if ($request->has('ids')) {
            $arr = explode(',', $request->ids);

            foreach ($arr as $sortOrder => $id) {
                $category = Category::find($id);
                $category->order = $sortOrder;
                $category->save();
            }
            $this->refreshPublicCacheFull();

            return ['success' => true, 'message' => 'Updated'];
        }
    }
}
