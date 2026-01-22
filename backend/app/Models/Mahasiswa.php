<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mahasiswa extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nim',
        'nama',
        'email',
        'prodi',
        'angkatan',
        'status',
    ];

    protected $casts = [
        'angkatan' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Scope untuk pencarian
     */
    public function scopeSearch($query, $search)
    {
        if (!$search) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('nim', 'like', "%{$search}%")
              ->orWhere('nama', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    /**
     * Scope untuk filter prodi
     */
    public function scopeFilterProdi($query, $prodi)
    {
        if (!$prodi) {
            return $query;
        }

        return $query->where('prodi', $prodi);
    }

    /**
     * Scope untuk filter status
     */
    public function scopeFilterStatus($query, $status)
    {
        if (!$status) {
            return $query;
        }

        return $query->where('status', $status);
    }

    /**
     * Scope untuk filter angkatan
     */
    public function scopeFilterAngkatan($query, $angkatan)
    {
        if (!$angkatan) {
            return $query;
        }

        return $query->where('angkatan', $angkatan);
    }
}