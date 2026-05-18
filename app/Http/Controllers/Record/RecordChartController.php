<?php

namespace App\Http\Controllers\Record;

use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use App\Services\PublicFrontCacheService;
use Illuminate\Http\Request;

class RecordChartController extends Controller
{
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

public function record($slug, PublicFrontCacheService $publicFrontCache)
{
    $payload = $publicFrontCache->getOrWarmRecord($slug);
    if ($payload === null) {
        abort(404);
    }

    return view(
        'front.recordchart.home.index',
        $payload
    );
}


    public function yearRecord(Request $request, Category $category, $year, PublicFrontCacheService $publicFrontCache)
    {
        $payload = $publicFrontCache->getOrWarmYearRecord($category, (int) $year);

        return view('front.recordchart.fullyear.index', $payload);
    }


}
