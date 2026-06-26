<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class ServiceRequestManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = ServiceRequest::with('service')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->paginate(15)->withQueryString();
        $allCount = ServiceRequest::count();

        return view('admin.service-requests.index', compact('requests', 'allCount'));
    }

    public function show(ServiceRequest $serviceRequest)
    {
        $serviceRequest->load('service');
        return view('admin.service-requests.show', compact('serviceRequest'));
    }

    public function updateStatus(Request $request, ServiceRequest $serviceRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,contacted,scheduled,completed,cancelled',
        ]);

        $serviceRequest->update($validated);

        return redirect()->back()->with('success', 'Status permintaan layanan berhasil diperbarui!');
    }
}
