<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lapangan extends Model
{
    protected $fillable = [
        'nama_lapangan',
        'jenis_lantai',
        'harga_per_jam',
        'diskon_persen',
        'diskon_berakhir_at',
        'foto_path',
        'deskripsi',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'harga_per_jam' => 'decimal:2',
            'diskon_persen' => 'integer',
            'diskon_berakhir_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function hasActiveDiscount(): bool
    {
        if ($this->diskon_persen <= 0) {
            return false;
        }

        if ($this->diskon_berakhir_at === null) {
            return true;
        }

        return $this->diskon_berakhir_at->isFuture();
    }

    public function effectiveHourlyPrice(): float
    {
        $basePrice = (float) $this->harga_per_jam;

        if (! $this->hasActiveDiscount()) {
            return $basePrice;
        }

        return round($basePrice * (100 - $this->diskon_persen) / 100, 2);
    }
}
