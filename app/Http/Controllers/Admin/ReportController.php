<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ReportMail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ReportController extends Controller
{
    const OWNER_EMAIL = '19240787@bsi.ac.id';

    public function index(Request $request)
    {
        $period  = $request->get('period', 'month'); // month | week | year | all
        $startDate = match($period) {
            'week'  => now()->subWeek(),
            'month' => now()->subMonth(),
            'year'  => now()->subYear(),
            default => null,
        };

        $orderQuery = Order::query();
        if ($startDate) $orderQuery->where('created_at', '>=', $startDate);

        // Ringkasan
        $totalOrders      = (clone $orderQuery)->count();
        $totalRevenue     = (clone $orderQuery)->where('status', '!=', 'cancelled')->sum('total');
        $totalProducts    = Product::count();
        $pendingOrders    = (clone $orderQuery)->where('status', 'pending')->count();
        $completedOrders  = (clone $orderQuery)->whereIn('status', ['delivered', 'completed'])->count();
        $cancelledOrders  = (clone $orderQuery)->where('status', 'cancelled')->count();
        $lowStock         = Product::where('stock', '<', 5)->where('is_active', true)->count();

        // Produk terlaris
        $topProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_revenue'))
            ->with('product')
            ->when($startDate, fn($q) => $q->whereHas('order', fn($oq) => $oq->where('created_at', '>=', $startDate)))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(10)
            ->get();

        // Daftar pesanan dengan semua ID
        $orders = (clone $orderQuery)->with('items.product')->latest()->paginate(20)->withQueryString();

        // Report ID unik untuk halaman ini
        $reportId = 'RPT-' . strtoupper(substr(md5($period . now()->format('Ymd')), 0, 10));

        return view('admin.reports.index', compact(
            'orders', 'totalOrders', 'totalRevenue', 'totalProducts',
            'pendingOrders', 'completedOrders', 'cancelledOrders',
            'lowStock', 'topProducts', 'period', 'reportId'
        ));
    }

    public function sendReport(Request $request)
    {
        $period = $request->get('period', 'month');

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

        $orderQuery = Order::query();
        if ($startDate) $orderQuery->where('created_at', '>=', $startDate);

        $stats = [
            'total_orders'     => (clone $orderQuery)->count(),
            'total_revenue'    => (clone $orderQuery)->where('status', '!=', 'cancelled')->sum('total'),
            'pending_orders'   => (clone $orderQuery)->where('status', 'pending')->count(),
            'completed_orders' => (clone $orderQuery)->whereIn('status', ['delivered', 'completed'])->count(),
            'cancelled_orders' => (clone $orderQuery)->where('status', 'cancelled')->count(),
            'total_products'   => Product::where('is_active', true)->count(),
            'low_stock'        => Product::where('stock', '<', 5)->where('is_active', true)->count(),
        ];

        $topProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_revenue'))
            ->with('product')
            ->when($startDate, fn($q) => $q->whereHas('order', fn($oq) => $oq->where('created_at', '>=', $startDate)))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        $recentOrders = (clone $orderQuery)->latest()->take(10)->get();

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

            return redirect()->route('admin.reports.index', ['period' => $period])
                ->with('success', "✅ Laporan periode \"{$periodLabel}\" berhasil dikirim ke " . self::OWNER_EMAIL);
        } catch (\Exception $e) {
            \Log::error('Manual report email failed: ' . $e->getMessage());
            return redirect()->route('admin.reports.index', ['period' => $period])
                ->with('error', '❌ Gagal mengirim laporan: ' . $e->getMessage());
        }
    }
}
