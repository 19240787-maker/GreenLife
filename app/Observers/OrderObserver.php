<?php

namespace App\Observers;

use App\Models\Order;
use App\Mail\OrderStatusUpdateMail;
use Illuminate\Support\Facades\Mail;

class OrderObserver
{
    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        // Check if status was changed and send email notification
        if ($order->wasChanged('status')) {
            $previousStatus = $order->getOriginal('status');
            $newStatus = $order->status;
            
            // Only send email for meaningful status changes (not when creating new orders)
            if ($previousStatus && $previousStatus !== $newStatus) {
                try {
                    // Send email immediately (not queued)
                    Mail::to($order->customer_email)->send(new OrderStatusUpdateMail($order, $previousStatus));
                    
                    \Log::info("Order status update email sent immediately for order {$order->order_number}: {$previousStatus} → {$newStatus}");
                } catch (\Exception $e) {
                    \Log::error("Failed to send order status update email for order {$order->order_number}: " . $e->getMessage());
                }
            }
        }
    }
}
