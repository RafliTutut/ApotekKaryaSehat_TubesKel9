<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\OrderItem;
use App\Models\PharmacyInfo;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index()
    {
        return view('admin.medicines.index', [
            'medicines' => Medicine::orderBy('name')->get(),
            'info' => PharmacyInfo::first() ?? new PharmacyInfo(),
        ]);
    }

    public function create()
    {
        return view('admin.medicines.form', ['medicine' => new Medicine()]);
    }

    public function edit(Medicine $medicine)
    {
        return view('admin.medicines.form', compact('medicine'));
    }

    public function store(Request $request)
    {
        Medicine::create($this->validated($request));

        return redirect()->route('admin.medicines.index')->with('success', 'Obat ditambahkan.');
    }

    public function update(Request $request, Medicine $medicine)
    {
        $medicine->update($this->validated($request));

        return redirect()->route('admin.medicines.index')->with('success', 'Data obat diperbarui.');
    }

    public function destroy(Medicine $medicine)
    {
        if (OrderItem::where('medicine_id', $medicine->id)->exists()) {
            return back()->withErrors(['medicine' => 'Obat sudah pernah dipesan. Ubah stok menjadi 0.']);
        }
        $medicine->delete();

        return back()->with('success', 'Obat dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
            'unit' => 'required|string|max:30',
            'packaging' => 'nullable|string|max:100',
            'dosage' => 'nullable|string',
            'warning' => 'nullable|string',
        ]);
        $data['requires_prescription'] = $request->boolean('requires_prescription');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('medicines', 'public');
        }

        return $data;
    }
}
