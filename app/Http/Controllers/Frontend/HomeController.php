<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Partner;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Testimonial;

class HomeController extends Controller
{
    /**
     * Display the homepage.
     */
    public function index()
    {
        $banners      = Banner::active()->sorted()->get();
        $categories   = Category::active()->sorted()->withCount('products')->get();
        $featured     = Product::active()->featured()->with('category')->latest()->take(8)->get();
        $bestSellers  = Product::active()->bestSeller()->with('category')->latest()->take(4)->get();
        $testimonials = Testimonial::active()->sorted()->take(6)->get();
        $partners     = Partner::active()->sorted()->get();
        $settings     = Setting::getByGroup();

        return view('frontend.home.index', compact(
            'banners',
            'categories',
            'featured',
            'bestSellers',
            'testimonials',
            'partners',
            'settings'
        ));
    }
}
