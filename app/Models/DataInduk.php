<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataInduk extends Model
{
    use HasFactory;

    /**
     * Tentukan koneksi database untuk model ini.
     */
    protected $connection = 'pgsql';

    /**
     * Tentukan nama tabel yang digunakan oleh model.
     * Kita tambahkan nama skema di depannya: 'nama_skema.nama_tabel'
     */
    protected $table = 'data_induk_tk.master_20250630'; // <-- UBAH BARIS INI

    /**
     * Atribut NIK yang di-masking secara default.
     *
     * @return string
     */
    // Masking NIK: 4 karakter awal
    public function getMaskedNikAttribute(): string
    {
        $nik = $this->attributes['nik'];
        return ($nik && strlen($nik) > 4) ? substr($nik, 0, 4) . str_repeat('*', strlen($nik) - 4) : 'NIK Tdk Valid';
    }

    // Masking Nama: 4 karakter awal
    public function getMaskedNamaAttribute(): string
    {
        $nama = $this->attributes['nama'];
        return ($nama && strlen($nama) > 4) ? substr($nama, 0, 4) . '**********' : 'Nama Tdk Valid';
    }
}