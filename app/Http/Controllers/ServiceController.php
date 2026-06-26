<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Gallery;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)->get();
        $galleries = Gallery::where('is_featured', true)
            ->orderBy('order')
            ->take(8)
            ->get();

        return view('frontend.services.index', compact('services', 'galleries'));
    }

    public function show($slug)
    {
        $service = Service::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $galleries = Gallery::where('service_id', $service->id)
            ->orderBy('order')
            ->get();

        return view('frontend.services.show', compact('service', 'galleries'));
    }
}
