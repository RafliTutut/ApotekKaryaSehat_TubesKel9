<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('user', 'items.medicine', 'prescription')->latest()->limit(50)->get();

        // Pesanan yang dibuka di panel pemeriksaan: pilihan admin, atau resep tertua yang menunggu
        $selected = $request->filled('order')
            ? Order::with('user', 'items.medicine', 'prescription')->find($request->query('order'))
            : ($orders->first(fn ($o) => $o->prescription && $o->prescription->status === 'menunggu') ?? $orders->first());

        return view('admin.orders', compact('orders', 'selected'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate(['status' => 'required|in:' . implode(',', Order::STATUSES)]);

        if ($order->status === 'ditolak') {
            return back()->withErrors(['status' => 'Pesanan yang ditolak tidak bisa diubah.']);
        }
        if (in_array($data['status'], ['diproses', 'siap diambil', 'selesai']) && $order->prescription && $order->prescription->status !== 'disetujui') {
            return back()->withErrors(['status' => 'Setujui resep terlebih dahulu.']);
        }

        $order->changeStatus($data['status']);

        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function verify(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        abort_unless($order->prescription && $order->prescription->status === 'menunggu', 404);
        $order->prescription->update($data);

        if ($data['status'] === 'ditolak') {
            $order->changeStatus('ditolak');
        }

        return back()->with('success', $data['status'] === 'disetujui' ? 'Resep disetujui.' : 'Pelanggan diminta mengunggah ulang resep.');
    }

    /** Menampilkan file resep di browser (disimpan di disk privat, hanya admin yang bisa membuka) */
    public function file(Order $order)
    {
        abort_unless($order->prescription, 404);

        return response()->file(Storage::disk('local')->path($order->prescription->file_path));
    }
}
