<?php

namespace App\Mail;

use App\Models\ServiceRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ServiceRequestReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public $serviceRequest;

    public function __construct(ServiceRequest $serviceRequest)
    {
        $this->serviceRequest = $serviceRequest;
    }

    public function build()
    {
        return $this->subject('Service Request Confirmation - ' . $this->serviceRequest->request_number)
                    ->view('emails.service-request-receipt')
                    ->with([
                        'serviceRequest' => $this->serviceRequest,
                    ]);
    }
}