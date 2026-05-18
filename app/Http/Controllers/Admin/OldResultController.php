<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use App\Models\Admin\Result;
use Illuminate\Http\Request;
use App\Models\User;

class OldResultController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
        public function index(Category $category)
    {
        $events=array();
        $results=Result::where('category_id', $category->id)->get();
        foreach($results as $result){
            $events[]=[
                'id' => $result->id,
                'title'=>$result->result,
                'start' => optional($result->created_at)->format("Y-m-d")
            ];
        }

        return view('admin.oldResult.index',['events' => $events]);
    }

}
?>
