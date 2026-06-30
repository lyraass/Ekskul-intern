<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'nis',
        'address',
        'gender',
        'photo',
    ];

    public function ekstrakurikulers()
    {
        return $this->belongsToMany(Ekstrakurikuler::class)
            ->withPivot('tahun_mulai')
            ->withTimestamps();
    }
}