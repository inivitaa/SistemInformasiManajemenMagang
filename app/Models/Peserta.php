<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    use HasFactory;

    protected $table = 'peserta';
    protected $guarded = [];
    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class, 'id');
    }

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'peserta_id');
    }   
}
