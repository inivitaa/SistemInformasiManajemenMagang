<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $guarded = [];

    // relasi ke peserta
    public function peserta()
    {
        return $this->belongsTo(Peserta::class);
    }
}
