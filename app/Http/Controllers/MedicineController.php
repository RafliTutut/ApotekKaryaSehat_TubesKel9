<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\PharmacyInfo;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function home()
    {
        return view('home', [
            'medicines' => Medicine::latest()->take(6)->get(),
        ]);
    }

    public function index(Request $request)
    {
        $medicines = Medicine::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = '%' . $request->q . '%';
                $query->where(fn ($w) => $w->where('name', 'like', $keyword)
                    ->orWhere('category', 'like', $keyword));
            })
            ->orderBy('name')
            ->simplePaginate(12)
            ->withQueryString();

        return view('medicines.index', compact('medicines'));
    }

    public function show(Medicine $medicine)
    {
        $info = PharmacyInfo::first();
        $text = urlencode("Halo Apotek Karya Sehat, saya ingin menanyakan harga & stok obat: {$medicine->name}");
        $waLink = $info ? "https://wa.me/{$info->whatsapp_number}?text={$text}" : null;

        return view('medicines.show', compact('medicine', 'waLink'));
    }

    public function info()
    {
        return view('info', [
            'info' => PharmacyInfo::first(),
        ]);
    }
}