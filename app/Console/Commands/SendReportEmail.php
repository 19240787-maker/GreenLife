<?php

namespace App\Console\Commands;

use App\Mail\ReportMail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class SendReportEmail extends Command
{
    protected $signature   = 'report:send {period=month : Periode laporan (week|month|year|all)}';
    protected $description = 'Kirim laporan penjualan ke email pemilik';

    // Email pemilik
    const OWNER_EMAIL = '19240787@bsi.ac.id';

    public function handle(): int
    {
        $period = $this->argument('period');

        $periodLabel = match($period) {
            'week'  => '7 Hari Terakhir',
            'month' => '30 Hari Terakhir',
            'year'  => '1 Tahun Terakhir',
            default => 'Semua Waktu',
        };

        $startDate = match($period) {
            'week'  => now()->subWeek(),
            'month' => now()->subMonth(),
            'year'  => now()->subYear(),
            default => null,
        };

        $this->info("Menyiapkan laporan periode: {$periodLabel}...");

        // Hitung stats
        $orderQuery = Order::query();
        if ($startDate) {
            $orderQuery->where('created_at', '>=', $startDate);
        }

        $stats = [
            'total_orders'     => (clone $orderQuery)->count(),
            'total_revenue'    => (clone $orderQuery)->where('status', '!=', 'cancelled')->sum('total'),
            'pending_orders'   => (clone $orderQuery)->where('status', 'pending')->count(),
            'completed_orders' => (clone $orderQuery)->whereIn('status', ['delivered', 'completed'])->count(),
            'cancelled_orders' => (clone $orderQuery)->where('status', 'cancelled')->count(),
            'total_products'   => Product::where('is_active', true)->count(),
            'low_stock'        => Product::where('stock', '<', 5)->where('is_active', true)->count(),
        ];

        // Produk terlaris (top 5)
        $topProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_revenue'))
            ->with('product')
            ->when($startDate, fn($q) => $q->whereHas('order', fn($oq) => $oq->where('created_at', '>=', $startDate)))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // 10 pesanan terbaru
        $recentOrders = (clone $orderQuery)->latest()->take(10)->get();

        // Report ID
        $reportId = 'RPT-' . strtoupper(substr(md5($period . now()->format('Ymd')), 0, 10));

        try {
            Mail::to(self::OWNER_EMAIL)->send(new ReportMail(
                $stats,
                $period,
                $periodLabel,
                $reportId,
                $topProducts,
                $recentOrders
            ));

            $this->info("✅ Laporan berhasil dikirim ke " . self::OWNER_EMAIL);
            $this->line("   ID Laporan : {$reportId}");
            $this->line("   Periode    : {$periodLabel}");
            $this->line("   Pesanan    : {$stats['total_orders']}");
            $this->line("   Pendapatan : Rp " . number_format($stats['total_revenue'], 0, ',', '.'));

            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error("❌ Gagal mengirim laporan: " . $e->getMessage());
            \Log::error('SendReportEmail failed: ' . $e->getMessage());

            return self::FAILURE;
        }
    }
}
