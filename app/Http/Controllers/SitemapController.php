<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SitemapController extends Controller
{
    //
    public function sitemap()
    {
        $path = public_path('sitemap.xml');

        if (!file_exists($path)) {
            abort(404);
        }

        $xml = file_get_contents($path);

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
