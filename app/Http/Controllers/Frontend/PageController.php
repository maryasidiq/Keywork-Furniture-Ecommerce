<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Faq;
use App\Models\Partner;
use App\Models\Setting;
use App\Models\Team;
use App\Models\Testimonial;

class PageController extends Controller
{
    /**
     * Display the About Us page.
     */
    public function about()
    {
        $settings     = Setting::getByGroup('about');
        $teams        = Team::active()->sorted()->get();
        $partners     = Partner::active()->sorted()->get();
        $certificates = Certificate::active()->sorted()->get();

        return view('frontend.pages.about', compact('settings', 'teams', 'partners', 'certificates'));
    }

    /**
     * Display the FAQ page.
     */
    public function faq()
    {
        $faqs = Faq::active()->sorted()->get();

        return view('frontend.pages.faq', compact('faqs'));
    }

    /**
     * Display the Promo page.
     */
    public function promo()
    {
        $promos = \App\Models\Promo::running()->latest()->get();

        return view('frontend.pages.promo', compact('promos'));
    }
}
