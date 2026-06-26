<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function orderReceipt($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items.product.category'])
            ->firstOrFail();

        return view('receipts.order', compact('order'));
    }

    public function serviceRequestReceipt($requestNumber)
    {
        $serviceRequest = ServiceRequest::where('request_number', $requestNumber)
            ->with('service')
            ->firstOrFail();

        return view('receipts.service-request', compact('serviceRequest'));
    }

    public function downloadOrderReceipt($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items.product.category'])
            ->firstOrFail();

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('receipts.order-pdf', compact('order'));
        
        return $pdf->download('order-receipt-' . $orderNumber . '.pdf');
    }

    public function downloadServiceRequestReceipt($requestNumber)
    {
        $serviceRequest = ServiceRequest::where('request_number', $requestNumber)
            ->with('service')
            ->firstOrFail();

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('receipts.service-request-pdf', compact('serviceRequest'));
        
        return $pdf->download('service-request-' . $requestNumber . '.pdf');
    }
}