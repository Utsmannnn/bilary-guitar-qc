<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inspeksi extends Model
{
    protected $table = 'inspeksi';

    protected $fillable = [
        'user_id',
        'model_gitar',
        'nomor_seri',
        'supplier',
        'kode_kerusakan_utama',
        'cf_akhir',
        'status_keputusan',
        'detail_gejala',
        'detail_hasil',
    ];

    protected $casts = [
        'detail_gejala' => 'array',
        'detail_hasil' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kerusakanUtama()
    {
        return $this->belongsTo(Kerusakan::class, 'kode_kerusakan_utama', 'kode');
    }
}