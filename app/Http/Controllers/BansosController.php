<?php

namespace App\Http\Controllers;

use App\Models\BansosAnalytic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BansosController extends Controller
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

        // Query dasar dengan filter
        $baseQuery = BansosAnalytic::query();
        foreach ($filterOptions as $key => $options) {
            if ($request->filled($key)) {
                $value = $request->input($key);
                $value === 'null' ? $baseQuery->whereNull($key) : $baseQuery->where($key, $value);
            }
        }

        // Total tenaga kerja terdata (setelah filter)
        $totalPekerja = $baseQuery->sum('total');

        // Fungsi pembantu untuk membuat query agregasi chart
        $createChartQuery = function($columnName) use ($baseQuery) {
            return (clone $baseQuery)
                ->select(
                    DB::raw("SUM(CASE WHEN {$columnName} = 't' THEN total ELSE 0 END) AS \"Ya\""),
                    DB::raw("SUM(CASE WHEN {$columnName} = 'f' THEN total ELSE 0 END) AS \"Tidak\""),
                    DB::raw("SUM(CASE WHEN {$columnName} IS NULL THEN total ELSE 0 END) AS \"N/A\"")
                )
                ->first()
                ->toArray();
        };

        // Ambil data untuk setiap chart
        $pkhData = $createChartQuery('menerima_pkh');
        $sembakoData = $createChartQuery('pernah_menerima_bantuan_sembako');
        $bpumData = $createChartQuery('pernah_menerima_bpum');
        $bstData = $createChartQuery('pernah_menerima_bst');
        $pbiData = $createChartQuery('penerima_bantuan_iuran');
        $cppData = $createChartQuery('pernah_menerima_cadangan_pangan_pemerintah');

        return view('bansos.index', [
            'totalPekerja' => $totalPekerja,
            'filterOptions' => $filterOptions,
            'currentFilters' => $request->all(),
            'pkhData' => $pkhData,
            'sembakoData' => $sembakoData,
            'bpumData' => $bpumData,
            'bstData' => $bstData,
            'pbiData' => $pbiData,
            'cppData' => $cppData,
        ]);
    }
}