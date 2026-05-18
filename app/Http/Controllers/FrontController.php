<?php

namespace App\Http\Controllers;

use App\Services\PublicFrontCacheService;
use Artesaos\SEOTools\Traits\SEOTools;

class FrontController extends Controller
{
    use SEOTools;

  public function webhook()
    {
      echo 'hi';
    }
    
    
    public function home(PublicFrontCacheService $publicFrontCache)
    {
        $cachedData = $publicFrontCache->getOrWarmHome();

        return view('front.home.index', $cachedData ?? []);
    }

    public function chart(PublicFrontCacheService $publicFrontCache)
    {
        $cachedData = $publicFrontCache->getOrWarmChart();

        $this->seo()->setTitle("Chart");

        return view('front.chart.index', $cachedData ?? []);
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
