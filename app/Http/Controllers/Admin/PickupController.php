<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class PickupController extends Controller
{
    public function index(Request $request)
    {
        $tabs = ['siap' => 'siap diambil', 'disiapkan' => 'diproses', 'selesai' => 'selesai'];
        $tab = array_key_exists($request->query('tab'), $tabs) ? $request->query('tab') : 'siap';

        $orders = Order::with('user', 'items.medicine', 'prescription')
            ->where('status', $tabs[$tab])
            ->when($tab === 'selesai', fn ($q) => $q->whereDate('updated_at', today()))
            ->latest('updated_at')->get();

        $selected = $request->filled('order')
            ? Order::with('user', 'items.medicine', 'prescription')->find($request->query('order'))
            : $orders->first();

        return view('admin.pickup', [
            'orders' => $orders,
            'selected' => $selected,
            'tab' => $tab,
            'countPreparing' => Order::where('status', 'diproses')->count(),
            'countReady' => Order::where('status', 'siap diambil')->count(),
            'countDone' => Order::where('status', 'selesai')->whereDate('updated_at', today())->count(),
        ]);
    }
}
