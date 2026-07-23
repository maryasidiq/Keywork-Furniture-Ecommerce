<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\InteriorConsultation;
use App\Models\Product;
use App\Models\QuoteRequest;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $stats = [
            'total_products'       => Product::count(),
            'active_products'      => Product::active()->count(),
            'featured_products'    => Product::featured()->count(),
            'new_quotes'           => QuoteRequest::new()->count(),
            'new_consultations'    => InteriorConsultation::new()->count(),
            'unread_messages'      => ContactMessage::unread()->count(),
            'total_quotes'         => QuoteRequest::count(),
            'total_consultations'  => InteriorConsultation::count(),
            'total_messages'       => ContactMessage::count(),
        ];

        $latestQuotes        = QuoteRequest::latest()->take(5)->get();
        $latestConsultations = InteriorConsultation::latest()->take(5)->get();
        $latestMessages      = ContactMessage::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latestQuotes', 'latestConsultations', 'latestMessages'));
    }
}
