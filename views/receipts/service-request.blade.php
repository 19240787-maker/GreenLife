@extends('layouts.app')

@section('title', 'Service Request Receipt - ' . $serviceRequest->request_number)

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-6">
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-dark-green flex items-center">
                        <i class="fas fa-leaf text-nature-green mr-3"></i>
                        GreenLife
                    </h1>
                    <p class="text-gray-600">Plant Shop & Installation Services</p>
                </div>
                <div class="text-right">
                    <h2 class="text-2xl font-bold text-dark-green">SERVICE REQUEST</h2>
                    <p class="text-gray-600">{{ $serviceRequest->created_at->format('F d, Y') }}</p>
                </div>
            </div>

            <!-- Request Number -->
            <div class="bg-nature-green text-white p-4 rounded-xl mb-6 text-center">
                <h3 class="text-xl font-bold">{{ $serviceRequest->request_number }}</h3>
                <p class="opacity-90">Status: 
                    <span class="px-3 py-1 bg-white/20 rounded-full text-sm font-semibold ml-2">
                        {{ ucfirst($serviceRequest->status) }}
                    </span>
                </p>
            </div>

            <!-- Customer & Service Info -->
            <div 