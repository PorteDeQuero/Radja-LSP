<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'booking_id', 'metode_pembayaran', 'jumlah_bayar', 'bukti_transfer_path', 'status', 'verified_at',
    ];

    protected function casts(): array
    {
        return ['jumlah_bayar' => 'decimal:2', 'verified_at' => 'datetime'];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
