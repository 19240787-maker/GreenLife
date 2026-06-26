<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'nullable|exists:services,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'address' => 'required|string',
            'property_type' => 'required|in:office,residential',
            'message' => 'nullable|string',
            'preferred_date' => 'nullable|date',
        ]);

        ServiceRequest::create($validated);

        return redirect()->back()->with('success', 'Permintaan layanan Anda telah berhasil dikirim! Tim kami akan segera menghubungi Anda.');
    }
}
