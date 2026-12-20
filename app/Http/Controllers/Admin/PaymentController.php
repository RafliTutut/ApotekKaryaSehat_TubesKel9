<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    private const PAID = ['dibayar', 'diproses', 'siap diambil', 'selesai'];

    public function index(Request $request)
    {
        $tab = in_array($request->query('tab'), ['menunggu', 'disetujui', 'ditolak', 'semua']) ? $request->query('tab') : 'menunggu';

        // Hanya pesanan dengan metode transfer yang perlu dicocokkan dengan mutasi rekening
        $base = fn () => Order::with('user')->where('payment_method', 'like', '%transfer%');

        $orders = $base()
            ->when($tab === 'menunggu', fn ($q) => $q->where('status', 'menunggu pembayaran'))
            ->when($tab === 'disetujui', fn ($q) => $q->whereIn('status', self::PAID))
            ->when($tab === 'ditolak', fn ($q) => $q->where('status', 'ditolak'))
            ->latest()->limit(30)->get();

        $selected = $request->filled('order') ? Order::with('user')->find($request->query('order')) : $orders->first();

        return view('admin.payments', [
            'orders' => $orders,
            'selected' => $selected,
            'tab' => $tab,
            'waiting' => $base()->where('status', 'menunggu pembayaran')->count(),
            'approvedToday' => $base()->whereIn('status', self::PAID)->whereDate('updated_at', today())->count(),
            'rejectedToday' => $base()->where('status', 'ditolak')->whereDate('updated_at', today())->count(),
        ]);
    }

    public function decide(Request $request, Order $order)
    {
        $data = $request->validate([
            'decision' => 'required|in:terima,tolak',
            'payment_note' => 'nullable|string|max:300',
        ]);

        abort_unless($order->status === 'menunggu pembayaran', 404);

        if ($data['decision'] === 'terima') {
            $order->changeStatus('dibayar');

            return back()->with('success', 'Pembayaran diterima. Status pesanan menjadi Dibayar.');
        }

        $order->changeStatus('ditolak', ['payment_note' => $data['payment_note'] ?? null]);

        return back()->with('success', 'Pembayaran ditolak dan stok dikembalikan.');
    }
}
