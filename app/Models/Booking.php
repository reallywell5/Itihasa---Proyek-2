<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'nama_penanggung_jawab',
        'nama_rombongan',
        'jumlah_anggota',
        'kota_asal',
        'no_hp',
        'museum_id',
        'promo_id',
        'promo_code',
        'discount_amount',
        'visit_date',
        'time_slot',
        'total_price',
        'status',
        'reschedule_count',
        'original_visit_date',
        'is_rombongan',
        'is_offline',
        'manifest',
        'cancellation_reason',
        'cancelled_at',
    ];

    protected $casts = [
        'manifest' => 'array',
        'is_rombongan' => 'boolean',
        'is_offline' => 'boolean',
        'cancelled_at' => 'datetime',
        'total_price' => 'integer',
        'discount_amount' => 'integer',
        'reschedule_count' => 'integer',
        'original_visit_date' => 'date',
    ];

    /**
     * Cek apakah booking dapat diubah jadwal kunjungannya (Kebijakan Reschedule Mandiri: H-1 & Max 1x).
     */
    public function isReschedulable(): bool
    {
        if ($this->status !== 'confirmed') {
            return false;
        }

        if ((int) $this->reschedule_count >= 1) {
            return false;
        }

        if (! $this->visit_date) {
            return false;
        }

        $visit = Carbon::parse($this->visit_date)->startOfDay();
        $tomorrow = Carbon::tomorrow()->startOfDay();

        // Minimal H-1: Tanggal kunjungan lama harus besok atau setelahnya
        return $visit->greaterThanOrEqualTo($tomorrow);
    }

    public function promo()
    {
        return $this->belongsTo(Promo::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function museum()
    {
        return $this->belongsTo(Museum::class);
    }

    public function items()
    {
        return $this->hasMany(BookingItem::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function getTicketItemsAttribute(): array
    {
        $items = $this->relationLoaded('items') ? $this->items : $this->items()->get();

        return $items->map(function (BookingItem $item) {
            return [
                'ticket_id' => $item->ticket_id,
                'ticket_name' => $item->ticket_name,
                'qty' => (int) $item->quantity,
                'price' => (int) $item->unit_price,
                'subtotal' => (int) ($item->quantity * $item->unit_price),
            ];
        })->all();
    }

    public function getTotalPaxAttribute(): int
    {
        $items = $this->relationLoaded('items') ? $this->items : $this->items()->get();
        $sum = (int) $items->sum('quantity');

        return $sum > 0 ? $sum : max(1, (int) ($this->jumlah_anggota ?? 1));
    }
}
