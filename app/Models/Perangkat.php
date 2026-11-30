<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Perangkat extends Model
{
    protected $table = 'tb_perangkat';

    protected $fillable = [
        'id_ruang',
        'nama_perangkat',
        'jumlah',
        'uom',
        'daya',
        'daya_min',
        'daya_max',
        'total_daya',
    ];

    /**
     * Pastikan angka dikirim ke frontend sebagai number, bukan string.
     */
    protected $casts = [
        'jumlah'     => 'integer',
        'daya'       => 'float',
        'daya_min'   => 'float',
        'daya_max'   => 'float',
        'total_daya' => 'float',
    ];

    /**
     * Append atribut agar frontend otomatis menerima nilai min & max
     * dengan berbagai variasi nama properti (daya_min, watt_min, dll).
     */
    protected $appends = [
        'daya_min',
        'daya_max',
        'watt_min',
        'watt_max',
        'daya_minimum',
        'daya_maksimum',
        'min_power',
        'max_power',
        'minimum',
        'maksimum',
    ];

    /**
     * Data default min & max berdasarkan alat ukur PZEM (dari CSV).
     */
    private const KNOWN_POWER_RANGES = [
        'setrika'              => ['min' => 165.8, 'max' => 331.0],
        'charger laptop rama'  => ['min' => 5.2,   'max' => 22.9],
        'charge hp zahra'      => ['min' => 3.1,   'max' => 18.4],
        'charger laptop zahra' => ['min' => 12.4,  'max' => 44.4],
        'solder 38 c'          => ['min' => 9.1,   'max' => 25.2],
        'led kak fahmi'        => ['min' => 2.3,   'max' => 3.5],
    ];

    /**
     * Nilai daya minimum.
     */
    public function getDayaMinAttribute(): float
    {
        if (isset($this->attributes['daya_min']) && $this->attributes['daya_min'] !== null) {
            return (float) $this->attributes['daya_min'];
        }

        $latest = $this->relationLoaded('latestRecordKwh') ? $this->latestRecordKwh : null;
        if ($latest && $latest->watt_min !== null) {
            return (float) $latest->watt_min;
        }

        $name = strtolower(trim((string) ($this->nama_perangkat ?? '')));
        if (isset(self::KNOWN_POWER_RANGES[$name])) {
            return self::KNOWN_POWER_RANGES[$name]['min'];
        }

        return (float) ($this->attributes['daya'] ?? 0);
    }

    /**
     * Nilai daya maksimum.
     */
    public function getDayaMaxAttribute(): float
    {
        if (isset($this->attributes['daya_max']) && $this->attributes['daya_max'] !== null) {
            return (float) $this->attributes['daya_max'];
        }

        $latest = $this->relationLoaded('latestRecordKwh') ? $this->latestRecordKwh : null;
        if ($latest && $latest->watt_max !== null) {
            return (float) $latest->watt_max;
        }

        $name = strtolower(trim((string) ($this->nama_perangkat ?? '')));
        if (isset(self::KNOWN_POWER_RANGES[$name])) {
            return self::KNOWN_POWER_RANGES[$name]['max'];
        }

        return (float) ($this->attributes['daya'] ?? 0);
    }

    public function getWattMinAttribute(): float
    {
        return $this->getDayaMinAttribute();
    }

    public function getWattMaxAttribute(): float
    {
        return $this->getDayaMaxAttribute();
    }

    public function getDayaMinimumAttribute(): float
    {
        return $this->getDayaMinAttribute();
    }

    public function getDayaMaksimumAttribute(): float
    {
        return $this->getDayaMaxAttribute();
    }

    public function getMinPowerAttribute(): float
    {
        return $this->getDayaMinAttribute();
    }

    public function getMaxPowerAttribute(): float
    {
        return $this->getDayaMaxAttribute();
    }

    public function getMinimumAttribute(): float
    {
        return $this->getDayaMinAttribute();
    }

    public function getMaksimumAttribute(): float
    {
        return $this->getDayaMaxAttribute();
    }

    /**
     * Get the ruang that owns this perangkat.
     */
    public function ruang(): BelongsTo
    {
        return $this->belongsTo(Ruang::class, 'id_ruang');
    }

    /**
     * Get all kWh records for this perangkat.
     */
    public function recordKwh(): HasMany
    {
        return $this->hasMany(RecordKwh::class, 'id_perangkat');
    }

    /**
     * Get the latest kWh record for this perangkat.
     */
    public function latestRecordKwh(): HasOne
    {
        return $this->hasOne(RecordKwh::class, 'id_perangkat')->latestOfMany('waktu');
    }

    /**
     * Automatically calculate total_daya before saving.
     */
    protected static function booted(): void
    {
        static::saving(function (Perangkat $perangkat): void {
            $perangkat->total_daya = $perangkat->jumlah * $perangkat->daya;
        });
    }
}
