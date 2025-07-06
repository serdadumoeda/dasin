<?php
namespace App\Http\Controllers;

use App\Models\DashboardAnalytic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Opsi filter, tidak ada perubahan
        $filterOptions = [
            'bekerja' => ['t' => 'Ya', 'f' => 'Tidak', 'null' => 'N/A'],
            'memiliki_sertifikasi_profesi' => ['t' => 'Ya', 'f' => 'Tidak', 'null' => 'N/A'],
            'pernah_ikut_pbk' => ['t' => 'Ya', 'f' => 'Tidak', 'null' => 'N/A'],
            'memiliki_usaha' => ['t' => 'Ya', 'f' => 'Tidak', 'null' => 'N/A'],
        ];

        // Query dasar dari Materialized View
        $baseQuery = DashboardAnalytic::query();

        // Menerapkan semua filter yang ada di request ke query
        // Logika ini sudah benar dan akan bekerja dengan formulir baru
        foreach ($filterOptions as $key => $options) {
            if ($request->filled($key)) {
                $value = $request->input($key);
                if ($value === 'null') {
                    $baseQuery->whereNull($key);
                } else {
                    $baseQuery->where($key, $value);
                }
            }
        }
        
        // Mengambil data agregat SETELAH query difilter
        $provinsiData = (clone $baseQuery)
            ->groupBy('kode_provinsi')
            ->select('kode_provinsi', DB::raw('SUM(total_pekerja) as total'))
            ->get()
            ->keyBy('kode_provinsi');

        $kabupatenData = (clone $baseQuery)
            ->groupBy('kode_kabupaten')
            ->select('kode_kabupaten', DB::raw('SUM(total_pekerja) as total'))
            ->get()
            ->keyBy('kode_kabupaten');

        // Mengembalikan data ke view
        return view('dashboard', [
            'totalPekerja' => $baseQuery->sum('total_pekerja'), // Total pekerja berdasarkan filter
            'provinsiData' => $provinsiData,
            'kabupatenData' => $kabupatenData,
            'filterOptions' => $filterOptions,
            'currentFilters' => $request->all(), // Mengirim semua filter saat ini
            'active_tab' => $request->input('active_tab', 'Nasional') // Mengambil tab aktif dari request
        ]);
    }
}