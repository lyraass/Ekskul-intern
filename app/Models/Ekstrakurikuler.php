<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Siswa;

class Ekstrakurikuler extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'penanggung_jawab',
        'status',
    ];

    public function siswas()
    {
        return $this->belongsToMany(Siswa::class)
            ->withPivot('tahun_mulai')
            ->withTimestamps();
    }
}