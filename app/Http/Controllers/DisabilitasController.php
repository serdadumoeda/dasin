<?php

namespace App\Http\Controllers;

use App\Models\DisabilitasAnalytic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DisabilitasController extends Controller
{
    public function index(Request $request)
    {
        $filterOptions = [
            'bekerja' => ['t' => 'Bekerja', 'f' => 'Tidak Bekerja', 'null' => 'N/A'],
            'memiliki_sertifikasi_profesi' => ['t' => 'Ya', 'f' => 'Tidak', 'null' => 'N/A'],
            'pernah_ikut_pbk' => ['t' => 'Ya', 'f' => 'Tidak', 'null' => 'N/A'],
            'pernah_ikut_pemagangan' => ['t' => 'Ya', 'f' => 'Tidak', 'null' => 'N/A'],
            'memiliki_usaha' => ['t' => 'Ya', 'f' => 'Tidak', 'null' => 'N/A'],
        ];

        // Query dasar yang akan kita gunakan untuk semua kalkulasi
        $baseQuery = DisabilitasAnalytic::query();

        // Terapkan filter ke query dasar
        foreach ($filterOptions as $key => $options) {
            if ($request->filled($key)) {
                $value = $request->input($key);
                $value === 'null' ? $baseQuery->whereNull($key) : $baseQuery->where($key, $value);
            }
        }
        
      
        // Semua kalkulasi sekarang dilakukan di Database untuk efisiensi maksimal

        // 1. Data untuk Kartu Total Tenaga Kerja (sudah benar)
        $totalPekerja = $baseQuery->sum('total');
        
        // 2. Fungsi pembantu untuk membuat query agregasi chart
        $createChartQuery = function($columnName) use ($baseQuery) {
            return (clone $baseQuery)
                ->select(
                    DB::raw("SUM(CASE WHEN {$columnName} = 't' THEN total ELSE 0 END) AS \"Ya\""),
                    DB::raw("SUM(CASE WHEN {$columnName} = 'f' THEN total ELSE 0 END) AS \"Tidak\""),
                    DB::raw("SUM(CASE WHEN {$columnName} IS NULL THEN total ELSE 0 END) AS \"Tidak Diketahui\"")
                )
                ->first()
                ->toArray();
        };

        // 3. Ambil data untuk setiap chart menggunakan fungsi pembantu
        $penglihatanData = $createChartQuery('kesulitan_penglihatan');
        $tanganJariData = $createChartQuery('kesulitan_menggunakan_tangan_jari');
        $bicaraKomunikasiData = $createChartQuery('kesulitan_berbicara_berkomunikasi');
        $pendengaranData = $createChartQuery('kesulitan_pendengaran');
        $belajarIntelektualData = $createChartQuery('kesulitan_belajar_pentelektual');
        $berjalanNaikTanggaData = $createChartQuery('kesulitan_berjalan_naik_tangga');
        // ====================================================================

        return view('disabilitas.index', [
            'totalPekerja' => $totalPekerja,
            'filterOptions' => $filterOptions,
            'currentFilters' => $request->all(),
            'penglihatanData' => $penglihatanData,
            'tanganJariData' => $tanganJariData,
            'bicaraKomunikasiData' => $bicaraKomunikasiData,
            'pendengaranData' => $pendengaranData,
            'belajarIntelektualData' => $belajarIntelektualData,
            'berjalanNaikTanggaData' => $berjalanNaikTanggaData,
        ]);
    }
}