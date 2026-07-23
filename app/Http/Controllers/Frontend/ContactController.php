<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\InteriorConsultation;
use App\Models\QuoteRequest;
use App\Models\Setting;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display the contact page.
     */
    public function index()
    {
        $settings = Setting::getByGroup('contact');

        return view('frontend.contact.index', compact('settings'));
    }

    /**
     * Store a contact message.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Pesan Anda telah berhasil dikirim. Kami akan menghubungi Anda segera.');
    }

    /**
     * Display the Quote Request form.
     */
    public function quoteRequest()
    {
        $categories = Category::active()->sorted()->get();

        return view('frontend.contact.quote-request', compact('categories'));
    }

    /**
     * Store a quote request.
     */
    public function storeQuoteRequest(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'whatsapp'       => 'required|string|max:20',
            'email'          => 'nullable|email|max:255',
            'company'        => 'nullable|string|max:255',
            'city'           => 'required|string|max:255',
            'category_id'    => 'nullable|exists:categories,id',
            'furniture_type' => 'required|string|max:255',
            'budget'         => 'required|string|max:255',
            'quantity'       => 'required|integer|min:1',
            'needed_date'    => 'nullable|date|after:today',
            'reference_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'notes'          => 'nullable|string|max:2000',
        ]);

        if ($request->hasFile('reference_file')) {
            $validated['reference_file'] = $request->file('reference_file')
                ->store('quote-requests', 'public');
        }

        QuoteRequest::create($validated);

        // Redirect to WhatsApp with pre-filled message
        $phone = Setting::getValue('whatsapp', '081234567890');
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $message = "Halo Admin Keywork Furniture,\n\n";
        $message .= "Saya baru saja mengirim Request Penawaran melalui website.\n\n";
        $message .= "Nama: {$validated['name']}\n";
        $message .= "Jenis: {$validated['furniture_type']}\n";
        $message .= "Budget: {$validated['budget']}\n";
        $message .= "Jumlah: {$validated['quantity']}\n\n";
        $message .= "Mohon ditindaklanjuti. Terima kasih.";

        $waUrl = 'https://wa.me/' . $phone . '?text=' . urlencode($message);

        return redirect()->away($waUrl);
    }

    /**
     * Display the Interior Consultation form.
     */
    public function consultation()
    {
        return view('frontend.contact.consultation');
    }

    /**
     * Store an interior consultation request.
     */
    public function storeConsultation(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'whatsapp'       => 'required|string|max:20',
            'email'          => 'nullable|email|max:255',
            'city'           => 'required|string|max:255',
            'room_type'      => 'required|string|max:255',
            'room_size'      => 'required|string|max:255',
            'interior_style' => 'required|string|max:255',
            'budget'         => 'required|string|max:255',
            'photos'         => 'nullable|array|max:3',
            'photos.*'       => 'image|mimes:jpg,jpeg,png|max:5120',
            'notes'          => 'nullable|string|max:2000',
        ]);

        // Handle photo uploads
        if ($request->hasFile('photos')) {
            $photoPaths = [];
            foreach ($request->file('photos') as $photo) {
                $photoPaths[] = $photo->store('consultations', 'public');
            }
            $validated['photos'] = $photoPaths;
        }

        InteriorConsultation::create($validated);

        // Redirect to WhatsApp
        $phone = Setting::getValue('whatsapp', '081234567890');
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $message = "Halo Admin Keywork Furniture,\n\n";
        $message .= "Saya baru saja mengajukan Konsultasi Interior melalui website.\n\n";
        $message .= "Nama: {$validated['name']}\n";
        $message .= "Ruangan: {$validated['room_type']}\n";
        $message .= "Gaya: {$validated['interior_style']}\n";
        $message .= "Budget: {$validated['budget']}\n\n";
        $message .= "Mohon dijadwalkan konsultasinya. Terima kasih.";

        $waUrl = 'https://wa.me/' . $phone . '?text=' . urlencode($message);

        return redirect()->away($waUrl);
    }
}
