<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property string $kategori
 * @property string $lokasi
 * @property string $tanggal
 * @property string $deskripsi
 * @property string|null $foto
 * @property string $status
 * @property float|null $latitude
 * @property float|null $longitude
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Laporan extends Model
{
    protected $fillable = [
        'user_id',
        'kategori',
        'lokasi',
        'tanggal',
        'deskripsi',
        'foto',
        'status',
        'latitude',
        'longitude',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
