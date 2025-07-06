<?php

namespace App\Http\Controllers;

use App\Models\JamsostkAnalytic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JamsostkController extends Controller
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
        $baseQuery = JamsostkAnalytic::query();
        foreach ($filterOptions as $key => $options) {
            if ($request->filled($key)) {
                $value = $request->input($key);
                $value === 'null' ? $baseQuery->whereNull($key) : $baseQuery->where($key, $value);
            }
        }

        // Total tenaga kerja terdata (setelah filter)
        $totalPekerja = $baseQuery->sum('total');

        // Fungsi pembantu untuk membuat query agregasi chart boolean
        $createBooleanChartQuery = function($columnName) use ($baseQuery) {
            return (clone $baseQuery)
                ->select(
                    DB::raw("SUM(CASE WHEN {$columnName} = 't' THEN total ELSE 0 END) AS \"Terdaftar\""),
                    DB::raw("SUM(CASE WHEN {$columnName} = 'f' THEN total ELSE 0 END) AS \"Tidak Terdaftar\""),
                    DB::raw("SUM(CASE WHEN {$columnName} IS NULL THEN total ELSE 0 END) AS \"N/A\"")
                )
                ->first()
                ->toArray();
        };

        // Data untuk chart Segmen Kepesertaan (non-boolean)
        $segmenData = (clone $baseQuery)
            ->groupBy('segmen_kepesertaan')
            ->select('segmen_kepesertaan', DB::raw('SUM(total) as count'))
            ->pluck('count', 'segmen_kepesertaan');

        // Ambil data untuk chart boolean lainnya
        $jkmData = $createBooleanChartQuery('terdaftar_jkmk');
        $jpData = $createBooleanChartQuery('terdaftar_jpk');
        $jkkData = $createBooleanChartQuery('terdaftar_jkkk');
        $jkpData = $createBooleanChartQuery('terdaftar_jkpk');
        $jhtData = $createBooleanChartQuery('terdaftar_jhtk');

        return view('jamsostk.index', [
            'totalPekerja' => $totalPekerja,
            'filterOptions' => $filterOptions,
            'currentFilters' => $request->all(),
            'segmenData' => $segmenData,
            'jkmData' => $jkmData,
            'jpData' => $jpData,
            'jkkData' => $jkkData,
            'jkpData' => $jkpData,
            'jhtData' => $jhtData,
        ]);
    }
}