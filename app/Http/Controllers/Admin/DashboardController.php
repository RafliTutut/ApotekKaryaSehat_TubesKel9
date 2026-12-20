<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Prescription;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** Status yang dihitung sebagai penjualan */
    private const PAID = ['dibayar', 'diproses', 'siap diambil', 'selesai'];

    public function index()
    {
        $today = Order::whereDate('created_at', today())->count();
        $yesterday = Order::whereDate('created_at', today()->subDay())->count();
        $trend = $yesterday > 0 ? round(($today - $yesterday) / $yesterday * 100) : null;

        // Grafik 6 bulan terakhir, dalam jutaan rupiah
        $months = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));
        $items = OrderItem::with('medicine', 'order')
            ->whereHas('order', fn ($q) => $q->whereIn('status', self::PAID)->where('created_at', '>=', $months->first()))
            ->get();

        $chart = $months->map(function ($month) use ($items) {
            $inMonth = $items->filter(fn ($i) => $i->order->created_at->isSameMonth($month));
            $sum = fn ($rows) => round($rows->sum(fn ($i) => $i->price * $i->quantity) / 1000000, 2);

            return [
                'label' => $month->locale('id')->translatedFormat('M'),
                'bebas' => $sum($inMonth->filter(fn ($i) => ! $i->medicine->requires_prescription)),
                'resep' => $sum($inMonth->filter(fn ($i) => $i->medicine->requires_prescription)),
            ];
        });

        return view('admin.dashboard', [
            'today' => $today,
            'trend' => $trend,
            'pending' => Prescription::where('status', 'menunggu')->count(),
            'skuCount' => Medicine::count(),
            'lowStock' => Medicine::where('stock', '<=', 10)->count(),
            'monthSales' => Order::whereIn('status', self::PAID)->where('created_at', '>=', now()->startOfMonth())->sum('total_price'),
            'chart' => $chart,
            'chartMax' => max(0.1, $chart->max(fn ($c) => max($c['bebas'], $c['resep']))),
            'recent' => Order::with('user', 'items.medicine')->latest()->take(3)->get(),
        ]);
    }

    public function report(Request $request)
    {
        $year = (int) $request->query('year', now()->year);
        $month = (int) $request->query('month', now()->month);
        $status = $request->query('status', 'semua');

        $base = Order::whereYear('created_at', $year)->whereMonth('created_at', $month);

        $groups = [
            'selesai' => ['selesai'],
            'diproses' => ['dibayar', 'diproses', 'siap diambil'],
            'verifikasi' => ['menunggu pembayaran'],
            'dibatalkan' => ['ditolak'],
        ];

        $orders = (clone $base)
            ->with('user', 'items.medicine', 'prescription')
            ->when(isset($groups[$status]), fn ($q) => $q->whereIn('status', $groups[$status]))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.report', [
            'orders' => $orders,
            'year' => $year,
            'month' => $month,
            'status' => $status,
            'total' => (clone $base)->count(),
            'done' => (clone $base)->where('status', 'selesai')->count(),
            'progress' => (clone $base)->whereIn('status', ['menunggu pembayaran', 'dibayar', 'diproses', 'siap diambil'])->count(),
            'revenue' => (clone $base)->whereIn('status', self::PAID)->sum('total_price'),
        ]);
    }
}
