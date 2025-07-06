<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DashboardAnalytic extends Model
{
    use HasFactory;

    /**
     * Tentukan koneksi database untuk model ini.
     *
     * @var string
     */
    protected $connection = 'pgsql'; // Pastikan ini aktif jika koneksi default Anda bukan pgsql

    /**
     * Arahkan model ini ke Materialized View kita,
     * dengan menyertakan nama skema.
     *
     * @var string
     */
    protected $table = 'data_induk_tk.mv_dashboard_final'; // <-- UBAH BARIS INI
}