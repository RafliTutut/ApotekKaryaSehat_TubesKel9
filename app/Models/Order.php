<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    public const STATUSES = ['menunggu pembayaran', 'dibayar', 'diproses', 'siap diambil', 'selesai', 'ditolak'];

    protected $fillable = [
        'user_id', 'total_price', 'status', 'payment_method', 'shipping_address',
        'payment_proof', 'payment_note',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function prescription()
    {
        return $this->hasOne(Prescription::class);
    }

    /** Kode tampilan, contoh: AKS-0007 */
    public function getCodeAttribute(): string
    {
        return 'AKS-' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }

    /** Ringkasan obat, contoh: "2x Amoxicillin 500 mg, 1x Vitamin C" */
    public function getItemsSummaryAttribute(): string
    {
        return $this->items->map(fn ($i) => $i->quantity . 'x ' . ($i->medicine->name ?? 'Obat'))->implode(', ');
    }

    /** Warna chip status untuk panel admin: green, amber, red, gray */
    public function getStatusChipAttribute(): string
    {
        return match ($this->status) {
            'menunggu pembayaran' => 'amber',
            'ditolak' => 'red',
            'selesai' => 'gray',
            default => 'green',
        };
    }

    /** Ubah status. Jika ditolak, stok obat dikembalikan. */
    public function changeStatus(string $status, array $extra = []): void
    {
        DB::transaction(function () use ($status, $extra) {
            if ($status === 'ditolak' && $this->status !== 'ditolak') {
                foreach ($this->items as $item) {
                    $item->medicine->increment('stock', $item->quantity);
                }
            }
            $this->update(['status' => $status] + $extra);
        });
    }
}
