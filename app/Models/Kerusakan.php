<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kerusakan extends Model
{
    protected $table = 'kerusakan';
    protected $primaryKey = 'kode';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['kode', 'nama', 'kategori', 'sop_perbaikan'];

    public function aturan()
    {
        return $this->hasMany(Aturan::class, 'kode_kerusakan', 'kode');
    }
}