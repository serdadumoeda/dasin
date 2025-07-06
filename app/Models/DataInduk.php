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
    public function getMaskedNikAttribute(): string
    {
        // Ambil nilai NIK dari atribut model
        $nik = $this->attributes['nik'];
    
        // Cek jika NIK ada dan panjangnya lebih dari 10 karakter
        if ($nik && strlen($nik) > 10) {
            // Jika valid, kembalikan NIK yang sudah di-masking
            return substr($nik, 0, 6) . '******' . substr($nik, -4);
        }
    
        // Jika NIK null, kosong, atau tidak valid, kembalikan string kosong atau teks placeholder
        // Ini adalah perbaikan untuk memastikan fungsi SELALU mengembalikan string.
        return 'NIK Tidak Tersedia';
    }
}