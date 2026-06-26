<?php

namespace App\Mail;

use App\Models\ServiceRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ServiceRequestStatusUpdateMail extends Mailable
{
    use Queueable, SerializesModels;

    public $serviceRequest;
    public $previousStatus;

    public function __construct(ServiceRequest $serviceRequest, $previousStatus = null)
    {
        $this->serviceRequest = $serviceRequest;
        $this->previousStatus = $previousStatus;
    }

    public function build()
    {
        $subject = 'Service Request Update - ' . $this->serviceRequest->request_number;
        
        if ($this->serviceRequest->status === 'completed') {
            $subject = 'Service Completed - ' . $this->serviceRequest->request_number;
        } elseif ($this->serviceRequest->status === 'scheduled') {
            $subject = 'Service Scheduled - ' . $this->serviceRequest->request_number;
        }

        return $this->subject($subject)
                    ->view('emails.service-request-status-update')
                    ->with([
                        'serviceRequest' => $this->serviceRequest,
                        'previousStatus' => $this->previousStatus,
                    ]);
    }
}