<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ekstrakurikuler extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'pembimbing_id',
        'jadwal',
        'deskripsi',
    ];
    public function pembimbing()
{
    return $this->belongsTo(Pembimbing::class);
}
}
