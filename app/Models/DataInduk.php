<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataInduk extends Model
{
    use HasFactory;

    protected $connection = 'pgsql';
    protected $table = 'data_induk_tk.master_20250630';

    // Accessor masking NIK
    public function getMaskedNikAttribute(): string
    {
        $nik = $this->attributes['nik'];
        return ($nik && strlen($nik) > 4) ? substr($nik, 0, 4) . str_repeat('*', strlen($nik) - 4) : 'NIK Tdk Valid';
    }

    // Accessor masking Nama
    public function getMaskedNamaAttribute(): string
    {
        $nama = $this->attributes['nama'];
        return ($nama && strlen($nama) > 4) ? substr($nama, 0, 4) . '**********' : 'Nama Tdk Valid';
    }
}
