<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdateMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $previousStatus;

    public function __construct(Order $order, $previousStatus = null)
    {
        $this->order = $order;
        $this->previousStatus = $previousStatus;
    }

    public function build()
    {
        $subject = 'Order Update - ' . $this->order->order_number;
        
        if ($this->order->status === 'delivered') {
            $subject = 'Order Delivered - ' . $this->order->order_number;
        } elseif ($this->order->status === 'shipped') {
            $subject = 'Order Shipped - ' . $this->order->order_number;
        }

        return $this->subject($subject)
                    ->view('emails.order-status-update')
                    ->with([
                        'order' => $this->order,
                        'previousStatus' => $this->previousStatus,
                    ]);
    }
}