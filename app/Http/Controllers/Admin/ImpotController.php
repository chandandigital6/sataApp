<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\TriggersPublicCacheRefresh;
use App\Http\Controllers\Controller;
use App\Models\Admin\Result;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class ImpotController extends Controller
{
    use TriggersPublicCacheRefresh;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.import.index');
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
            'file' => 'required|file'
        ]);

       DB::beginTransaction();
       try{
       $resultArr = $this->csvToArray($request->file('file'));
           foreach ($resultArr as $value)
           {
               $category_id = (int)$value['category_id'];
               if (!$category_id) continue;
               $result = Result::whereCategoryId($category_id)->whereDate('created_at', $value['created_at'])->first();

               if ($result == null){
                    $result = new Result;
               }


               $result->category_id = $category_id;
               $result->result = $value['result'];//resullt
               $result->created_at = Carbon::parse($value['created_at']);
               $result->updated_at = Carbon::parse($value['created_at']);
               $result->save();
           }
           DB::commit();
           $this->refreshPublicCacheFull();

           return back()->with('success', "Data Imported Successfully");
       }catch (\Exception $exception){
           DB::rollBack();
           return back()->WithErrors("Data Not Imported due to ".$exception->getMessage());
       }

    }

    private function csvToArray(UploadedFile $filename, string $delimiter=",")
    {
        $header = null;
        $data = [];
        if ($handle = fopen($filename, 'r')){
            while (($row = fgetcsv($handle, 1000, $delimiter)) !== false)
            {
                if (!$header)
                    $header = array_map(function ($string){
                        $string_to_remove = "&#8203;";
                        return str_replace($string_to_remove, "", $string);
                    }, $row);
                else
                    $data[] = array_combine($header, $row);
            }
            fclose($handle);
        }
        return $data;
    }
}
