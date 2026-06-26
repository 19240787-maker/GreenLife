<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $stats;
    public string $period;
    public string $periodLabel;
    public string $reportId;
    public $topProducts;
    public $recentOrders;

    public function __construct(array $stats, string $period, string $periodLabel, string $reportId, $topProducts, $recentOrders)
    {
        $this->stats        = $stats;
        $this->period       = $period;
        $this->periodLabel  = $periodLabel;
        $this->reportId     = $reportId;
        $this->topProducts  = $topProducts;
        $this->recentOrders = $recentOrders;
    }

    public function build()
    {
        return $this->subject('Laporan GreenLife - ' . $this->periodLabel . ' (' . now()->format('d M Y') . ')')
                    ->view('emails.report')
                    ->with([
                        'stats'        => $this->stats,
                        'period'       => $this->period,
                        'periodLabel'  => $this->periodLabel,
                        'reportId'     => $this->reportId,
                        'topProducts'  => $this->topProducts,
                        'recentOrders' => $this->recentOrders,
                    ]);
    }
}
