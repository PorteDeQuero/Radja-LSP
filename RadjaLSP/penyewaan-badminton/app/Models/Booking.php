<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 'lapangan_id', 'tanggal', 'jam_mulai', 'jam_selesai',
        'total_harga', 'status', 'catatan_admin',
    ];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'total_harga' => 'decimal:2'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lapangan(): BelongsTo
    {
        return $this->belongsTo(Lapangan::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
