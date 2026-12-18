<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    // Membuat pesanan dari halaman detail obat.
    // Stok dikurangi saat pesanan dibuat. File resep disimpan di disk 'local'
    // (privat, storage/app/private) karena berisi data kesehatan.
    public function store(Request $request)
    {
        $data = $request->validate([
            'medicine_id' => 'required|exists:medicines,id',
            'quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:bayar di apotek,transfer bank',
            'shipping_address' => 'nullable|string|max:500',
            'prescription' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        DB::transaction(function () use ($request, $data) {
            $medicine = Medicine::lockForUpdate()->findOrFail($data['medicine_id']);

            if ($data['quantity'] > $medicine->stock) {
                throw ValidationException::withMessages(['quantity' => 'Stok tidak cukup.']);
            }

            if ($medicine->requires_prescription && ! $request->hasFile('prescription')) {
                throw ValidationException::withMessages(['prescription' => 'Obat ini wajib resep dokter.']);
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'total_price' => $medicine->price * $data['quantity'],
                'status' => 'menunggu pembayaran',
                'payment_method' => $data['payment_method'],
                'shipping_address' => $data['shipping_address'] ?? null,
            ]);

            $order->items()->create([
                'medicine_id' => $medicine->id,
                'quantity' => $data['quantity'],
                'price' => $medicine->price,
            ]);

            if ($request->hasFile('prescription')) {
                $order->prescription()->create([
                    'file_path' => $request->file('prescription')->store('prescriptions', 'local'),
                    'status' => 'menunggu',
                ]);
            }

            $medicine->decrement('stock', $data['quantity']);
        });

        return redirect()->route('orders.mine')->with('success', 'Pesanan berhasil dibuat.');
    }

    // Daftar pesanan milik pelanggan yang sedang login
    public function myOrders(Request $request)
    {
        $orders = $request->user()->orders()->with('items.medicine', 'prescription')->latest()->get();

        return view('orders.mine', compact('orders'));
    }
}
