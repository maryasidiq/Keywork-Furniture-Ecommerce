<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;

class PortfolioController extends Controller
{
    /**
     * Display portfolio listing.
     */
    public function index()
    {
        $portfolios = Portfolio::active()
            ->sorted()
            ->with('images')
            ->paginate(9);

        return view('frontend.portfolio.index', compact('portfolios'));
    }

    /**
     * Display a single portfolio detail.
     */
    public function show(string $slug)
    {
        $portfolio = Portfolio::active()
            ->with('images')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('frontend.portfolio.show', compact('portfolio'));
    }
}
