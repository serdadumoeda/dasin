<?php
namespace App\Http\Controllers;

use App\Models\DemografiAnalytic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DemografiController extends Controller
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
        $baseQuery = DemografiAnalytic::query();

        // Terapkan filter ke query dasar
        foreach ($filterOptions as $key => $options) {
            if ($request->filled($key)) {
                $value = $request->input($key);
                $value === 'null' ? $baseQuery->whereNull($key) : $baseQuery->where($key, $value);
            }
        }

        // PERBAIKAN: Semua agregasi data sekarang menggunakan $baseQuery yang sudah difilter

        // 1. Data untuk Kartu Total Tenaga Kerja
        $totalPekerja = $baseQuery->sum('total');
        
        // 2. Data untuk Chart Jenis Kelamin
        $jenisKelaminData = (clone $baseQuery)
            ->groupBy('jenis_kelamin')
            ->select('jenis_kelamin', DB::raw('SUM(total) as count'))
            ->pluck('count', 'jenis_kelamin');

        // 3. Data untuk Chart Piramida Penduduk
        $umurDataRaw = (clone $baseQuery)
            ->groupBy('kelompok_umur', 'jenis_kelamin')
            ->select('kelompok_umur', 'jenis_kelamin', DB::raw('SUM(total) as count'))
            ->orderBy('kelompok_umur')
            ->get();
        
        $kelompokUmurData = [];
        foreach($umurDataRaw as $data) {
            $kelompokUmurData[$data->kelompok_umur][$data->jenis_kelamin] = $data->count;
        }

        // 4. Data untuk Chart Pendidikan (Treemap)
        $pendidikanData = (clone $baseQuery)
            ->groupBy('pendidikan_formal')
            ->select('pendidikan_formal', DB::raw('SUM(total) as count'))
            ->pluck('count', 'pendidikan_formal');
        
        // 5. Data untuk Chart Kesejahteraan
        $kesejahteraanData = (clone $baseQuery)
            ->groupBy('desil_kesejahteraan')
            ->select('desil_kesejahteraan', DB::raw('SUM(total) as count'))
            ->pluck('count', 'desil_kesejahteraan')
            ->sortKeys();

        return view('demografi.index', [
            'totalPekerja' => $totalPekerja,
            'filterOptions' => $filterOptions,
            'currentFilters' => $request->all(),
            'jenisKelaminData' => $jenisKelaminData,
            'kelompokUmurData' => $kelompokUmurData,
            'pendidikanData' => $pendidikanData,
            'kesejahteraanData' => $kesejahteraanData,
        ]);
    }
}