<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PharmacyInfo;
use Illuminate\Http\Request;

class PharmacyInfoController extends Controller
{
    /** Form profil apotek sekarang satu halaman dengan Kelola Data Obat */
    public function edit()
    {
        return redirect(route('admin.medicines.index') . '#profil');
    }

    public function update(Request $request)
    {
        // Terima format bebas: "+62 811-2607-114", "0811 2607 114", dll. Simpan sebagai 62xxxxxxxxxx.
        $wa = preg_replace('/\D+/', '', (string) $request->input('whatsapp_number'));
        if (str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        }
        $request->merge(['whatsapp_number' => $wa]);

        PharmacyInfo::firstOrFail()->update($request->validate([
            'name' => 'required|string|max:150',
            'apj' => 'nullable|string|max:150',
            'history' => 'nullable|string',
            'vision' => 'nullable|string',
            'address' => 'required|string|max:255',
            'opening_hours' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'whatsapp_number' => ['required', 'regex:/^62[0-9]{8,13}$/'],
        ]));

        return redirect(route('admin.medicines.index') . '#profil')->with('success', 'Profil apotek disimpan.');
    }
}
