<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecordKwh extends Model
{
    protected $table = 'tb_record_kwh';

    protected $fillable = [
        'id_perangkat',
        'nama_alat',
        'watt_min',
        'watt_max',
        'watt_rata',
        'arus_min',
        'arus_max',
        'tegangan',
        'pf',
        'durasi',
        'sampel',
        'waktu',
    ];

    protected $casts = [
        'waktu' => 'datetime',
    ];

    /**
     * Get the perangkat associated with this record.
     */
    public function perangkat(): BelongsTo
    {
        return $this->belongsTo(Perangkat::class, 'id_perangkat');
    }
}
