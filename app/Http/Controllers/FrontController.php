<?php

namespace App\Http\Controllers;

use App\Services\PublicFrontCacheService;
use Artesaos\SEOTools\Traits\SEOTools;
use App\Models\Admin\Category;


class FrontController extends Controller
{
    use SEOTools;


    public function home(PublicFrontCacheService $publicFrontCache)
{
    $cachedData = $publicFrontCache->getOrWarmHome();

    $titles = collect($cachedData['results'] ?? [])
        ->merge($cachedData['ressect'] ?? [])
        ->pluck('title')
        ->filter()
        ->unique()
        ->values();

    $categorySlugs = Category::whereIn('title', $titles)
        ->pluck('url', 'title');

    $cachedData['categorySlugs'] = $categorySlugs;

    return view('front.home.index', $cachedData ?? []);
}
    
    

    
    public function chart(PublicFrontCacheService $publicFrontCache)
{
    $cachedData = $publicFrontCache->getOrWarmChart();

    $now = now();

    $cachedData['chartMonths'] = [
        [
            'title' => $now->copy()->format('F') . ' Result Chart ' . $now->year,
            'data'  => $cachedData['data'] ?? [],
        ],
        [
            'title' => $now->copy()->subMonth()->format('F') . ' Result Chart ' . $now->copy()->subMonth()->year,
            'data'  => $cachedData['predata'] ?? [],
        ],
        [
            'title' => $now->copy()->subMonths(2)->format('F') . ' Result Chart ' . $now->copy()->subMonths(2)->year,
            'data'  => $cachedData['presdata'] ?? [],
        ],
    ];

    $this->seo()->setTitle('Chart');

    return view('front.chart.index', $cachedData);
}

    public function products()
    {
        $this->seo()->setTitle("Products");
        return view('front.products.index');
    }

    public function singleProduct()
    {
        $this->seo()->setTitle("Product Name");
        return view('front.products.single');
    }

    public function services()
    {
        $this->seo()->setTitle("Services");
        return view('front.services.index');
    }

    public function aboutUs()
    {
        $this->seo()->setTitle("About Us");
        return view('front.chart.index');
    }

    public function contactUs()
    {
        $this->seo()->setTitle("Contact Us");
        return view('front.contact-us.index');
    }

    public function privacyPolicy()
    {
        $this->seo()->setTitle("Privacy Policy");
        return view('front.privacy-policy.index');
    }

    public function termsConditions()
    {
        $this->seo()->setTitle("Terms And Conditions");
        return view('front.terms-conditions.index');
    }
}
