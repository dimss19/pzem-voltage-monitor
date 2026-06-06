<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'device_id',
    'voltage',
    'current',
    'power',
    'energy',
    'frequency',
    'power_factor',
    'status',
    'created_at'
])]
class SensorData extends Model
{
    /**
     * Nama tabel yang diasosiasikan dengan model.
     *
     * @var string
     */
    protected $table = 'sensor_data';

    /**
     * Menonaktifkan timestamps bawaan Laravel (created_at & updated_at).
     * Kita hanya memakai created_at secara manual.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Konfigurasi tipe data casting jika diperlukan.
     *
     * @var array
     */
    protected $casts = [
        'voltage' => 'double',
        'current' => 'double',
        'power' => 'double',
        'energy' => 'double',
        'frequency' => 'double',
        'power_factor' => 'double',
        'created_at' => 'datetime',
    ];
}
